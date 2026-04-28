<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\QuizAttemptAnswer;
use App\Models\QuizQuestion;
use App\Services\CertificateService;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    public function create($courseId)
    {
        $this->authorizeInstructor();

        return view('quizzes.create', compact('courseId'));
    }

    public function store(Request $request, $courseId)
    {
        $this->authorizeInstructor();

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'type' => ['required', 'in:mcq,true_false,fill_blank,mixed'],
            'is_final' => ['nullable', 'boolean'],
            'pass_mark' => ['required', 'integer', 'min:1', 'max:100'],
            'questions' => ['required', 'array', 'min:1'],
            'questions.*.question' => ['required', 'string'],
            'questions.*.type' => ['required', 'in:mcq,true_false,fill_blank'],
            'questions.*.correct_answer' => ['required', 'string'],
            'questions.*.marks' => ['required', 'integer', 'min:1', 'max:100'],
            'questions.*.options' => ['nullable', 'string'],
            'questions.*.feedback' => ['nullable', 'string'],
        ]);

        if (!empty($validated['is_final']) && (bool) $validated['is_final']) {
            Quiz::where('course_id', $courseId)->where('is_final', true)->update(['is_final' => false]);
        }

        $quiz = Quiz::create([
            'course_id' => $courseId,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'type' => $validated['type'],
            'is_final' => (bool) ($validated['is_final'] ?? false),
            'pass_mark' => $validated['pass_mark'],
            'is_active' => true,
        ]);

        foreach ($validated['questions'] as $questionData) {
            $type = $questionData['type'];
            $options = null;

            if ($type === 'mcq') {
                $options = collect(explode('|', (string) ($questionData['options'] ?? '')))
                    ->map(fn ($item) => trim($item))
                    ->filter()
                    ->values()
                    ->all();
            } elseif ($type === 'true_false') {
                $options = ['true', 'false'];
            }

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question' => $questionData['question'],
                'type' => $type,
                'options' => $options,
                'correct_answer' => trim((string) $questionData['correct_answer']),
                'marks' => (int) $questionData['marks'],
                'feedback' => $questionData['feedback'] ?? null,
            ]);
        }

        return redirect()->route('courses.details', $courseId)->with('success', 'Quiz created successfully.');
    }

    public function show(Quiz $quiz)
    {
        $quiz->load(['questions', 'course']);
        $isStudent = auth()->check() && auth()->user()->role === 'student';

        $latestAttempt = null;
        if ($isStudent) {
            $latestAttempt = QuizAttempt::where('quiz_id', $quiz->id)
                ->where('student_id', auth()->id())
                ->latest('id')
                ->with('answers.question')
                ->first();
        }

        return view('quizzes.show', compact('quiz', 'latestAttempt', 'isStudent'));
    }

    public function submit(Request $request, Quiz $quiz)
    {
        $this->authorizeStudent();

        $quiz->load('questions', 'course');

        $attempt = QuizAttempt::create([
            'quiz_id' => $quiz->id,
            'student_id' => auth()->id(),
            'submitted_at' => now(),
        ]);

        $totalMarks = 0;
        $score = 0;

        foreach ($quiz->questions as $question) {
            $totalMarks += (int) $question->marks;

            $answerInput = trim((string) $request->input('answers.' . $question->id, ''));
            $expected = trim((string) $question->correct_answer);
            $isCorrect = strcasecmp($answerInput, $expected) === 0;
            $marksAwarded = $isCorrect ? (int) $question->marks : 0;

            $score += $marksAwarded;

            QuizAttemptAnswer::create([
                'attempt_id' => $attempt->id,
                'question_id' => $question->id,
                'answer' => $answerInput,
                'is_correct' => $isCorrect,
                'marks_awarded' => $marksAwarded,
                'feedback' => $isCorrect
                    ? 'Correct answer.'
                    : ($question->feedback ?: ('Incorrect. Correct answer: ' . $expected)),
            ]);
        }

        $percentage = $totalMarks > 0 ? (int) round(($score / $totalMarks) * 100) : 0;
        $passed = $percentage >= (int) $quiz->pass_mark;

        $attempt->update([
            'score' => $score,
            'total_marks' => $totalMarks,
            'percentage' => $percentage,
            'passed' => $passed,
        ]);

        if ($quiz->is_final && $passed) {
            Enrollment::where('student_id', auth()->id())
                ->where('course_id', $quiz->course_id)
                ->update(['final_quiz_passed' => true]);
        }

        app(CertificateService::class)->ensureGeneratedForCourseCompletion((int) auth()->id(), (int) $quiz->course_id);

        return redirect()->route('quizzes.results', $attempt->id);
    }

    public function result(QuizAttempt $attempt)
    {
        if ((int) $attempt->student_id !== (int) auth()->id() && !in_array(auth()->user()->role, ['admin', 'instructor', 'teacher'], true)) {
            abort(403, 'Unauthorized Access');
        }

        $attempt->load(['quiz.course', 'answers.question']);

        return view('quizzes.result', compact('attempt'));
    }

    private function authorizeInstructor(): void
    {
        if (!in_array(auth()->user()?->role, ['admin', 'instructor', 'teacher'], true)) {
            abort(403, 'Unauthorized Access');
        }
    }

    private function authorizeStudent(): void
    {
        if (auth()->user()?->role !== 'student') {
            abort(403, 'Unauthorized Access');
        }
    }
}
