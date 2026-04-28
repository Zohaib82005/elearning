<?php

namespace App\Http\Controllers;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Category;
use App\Models\User;
use App\Models\Bookmark;
use App\Models\LessonProgress;
use App\Models\QuizAttempt;
use App\Models\AssignmentSubmission;
use App\Models\Announcement;
use App\Models\Certificate;
use App\Services\CertificateService;
use Illuminate\Support\Facades\Validator;
 use Illuminate\Support\Facades\Storage;
class CourseController extends Controller
{
	

// AJAX search
    public function search(Request $request)
    {
        $search = $request->input('query');
        $canManageLessons = in_array(auth()->user()->role, ['instructor', 'teacher']);
        $categoryId = $request->input('category_id');
        $instructorId = $request->input('instructor_id');
        $difficulty = $request->input('difficulty');

        $courses = Course::query()
            ->with(['category', 'instructor'])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('tags', 'like', "%{$search}%")
                        ->orWhere('clo', 'like', "%{$search}%");
                });
            })
            ->when($categoryId, fn ($query) => $query->where('category_id', $categoryId))
            ->when($instructorId, fn ($query) => $query->where('uploaded_by', $instructorId))
            ->when($difficulty, fn ($query) => $query->where('difficulty', $difficulty))
            ->get();

        // Return HTML for table rows
        $output = '';
        if ($courses->count() > 0) {
            foreach ($courses as $course) {
                $categoryName = $course->category->name ?? 'N/A';
                $output .= '
                <tr>
                    <td>'.$course->id.'</td>
					<td>'.($course->thumbnail ? 'Available' : 'N/A').'</td>
					<td>'.$categoryName.'</td>
					<td>'.$course->title.'</td>
					<td>'.$course->description.'</td>
					<td>'.$course->difficulty.'</td>
					<td>'.($course->tags ?: 'N/A').'</td>
					<td>'.($course->clo ?: 'N/A').'</td>
					<td>'.($canManageLessons
            ? '<div class="d-flex gap-2"><a class="btn btn-sm btn-success" href="'.route('lessons.create', $course->id).'">Add Lesson</a><a class="btn btn-sm btn-info text-white" href="'.url('courses/details', $course->id).'">View Details</a></div>'
                        : '-').'</td>
					<td>'.($canManageLessons
                        ? '-'
            : '<a class="btn btn-sm btn-info text-white" href="'.url('courses/details', $course->id).'">View Details</a>').'</td>
                </tr>
                ';
            }
        } else {
            $output .= '<tr><td colspan="10" class="text-center">No courses found</td></tr>';
        }

        return response()->json(['table_data' => $output]);
    }
 
public function destroy($id)
{
    $course = Course::findOrFail($id);

    $this->authorizeCourseOwnership($course);

    // Check if file exists and delete it
    if ($course->thumbnail && Storage::disk('public')->exists($course->thumbnail)) {
					Storage::disk('public')->delete($course->thumbnail);
	 }

    // Delete record from database
    $course->delete();
     return redirect()->back()->with('success','Course Deleted');

   }
   
public function create()
{
    $categories = Category::get();
    return view('coursecreate', compact('categories'));
}	
  public function store(Request $request)
{ 
   
   $validator = Validator::make($request->all(), [
        'thumbnail' => 'required|file|mimes:pdf,mp4,mov,avi,jpg,jpeg,png|max:20480',
        'category_id' => 'required',
        'title' => 'required',
        'description' => 'required',
        'difficulty' => 'required',
                'tags' => 'nullable|string|max:255',
                'clo' => 'nullable|string|max:255',
    ]);

    if ($validator->fails()) {
        return back()->withErrors($validator)->withInput();
    }
   if ($request->hasFile('thumbnail')) {

        // store file in storage/app/public/courses
        $filePath = $request->file('thumbnail')
                            ->store('courses', 'public');
    }

		   Course::create([
                'uploaded_by' => auth()->id(),
				'category_id' => $request->category_id,
				'title' => $request->title,
				'description' => $request->description,
				'difficulty' => $request->difficulty,
                'thumbnail' => $filePath,
                'tags' => $request->tags,
                'clo' => $request->clo
				 
			]);

    return redirect()->back()->with('success','Course Created');
}
public function edit($id)
{    $categories = Category::get();
    $course = Course::where('id',$id)->first();

    $this->authorizeCourseOwnership($course);

    return view('courseedite', compact('course','categories'));
}

 public function update(Request $request,$id)
{ 
   
   $validator = Validator::make($request->all(), [
         'category_id' => 'required',
        'title' => 'required',
        'description' => 'required',
        'difficulty' => 'required',
        'tags' => 'nullable|string|max:255',
        'clo' => 'nullable|string|max:255',
    ]);

    if ($validator->fails()) {
        return back()->withErrors($validator)->withInput();
    }
   if ($request->hasFile('thumbnail')) {

        // store file in storage/app/public/courses
        $filePath = $request->file('thumbnail')
                            ->store('courses', 'public');
    }

           $course = Course::findOrFail($id); // $id is the course id you want to update

           $this->authorizeCourseOwnership($course);

// Check if a new thumbnail is uploaded
			if ($request->hasFile('thumbnail')) {
    // Optionally delete old thumbnail
				if ($course->thumbnail && Storage::disk('public')->exists($course->thumbnail)) {
					Storage::disk('public')->delete($course->thumbnail);
				}

				$filePath = $request->file('thumbnail')->store('thumbnails', 'public');
				$course->thumbnail = $filePath;
			}

			// Update other fields
			$course->category_id = $request->category_id;
			$course->title       = $request->title;
			$course->description = $request->description;
			$course->difficulty  = $request->difficulty;
            $course->tags        = $request->tags;
            $course->clo         = $request->clo;

			// Save the changes
			$course->save();

    return redirect()->back()->with('success','Course Updated');
}

    private function authorizeCourseOwnership(Course $course): void
    {
        $role = auth()->user()?->role;

        if ($role === 'teacher') {
            return;
        }

        if ($role === 'instructor' && (int) $course->uploaded_by === (int) auth()->id()) {
            return;
        }

        abort(403, 'You are not allowed to modify this course.');
    }

	public function show()
	{    
		$studentId = auth()->id(); // current student
            $request = request();

	    $enrolledIds = Enrollment::where('student_id', $studentId)
					->pluck('course_id')   // get only course_id
					->toArray();

       $courses = Course::with(['bookmarks', 'category', 'instructor'])
            ->when($request->filled('category_id'), fn ($query) => $query->where('category_id', $request->category_id))
            ->when($request->filled('instructor_id'), fn ($query) => $query->where('uploaded_by', $request->instructor_id))
            ->when($request->filled('difficulty'), fn ($query) => $query->where('difficulty', $request->difficulty))
            ->get();

       $categories = Category::orderBy('name')->get();
       $instructors = User::whereIn('role', ['instructor', 'teacher'])->orderBy('name')->get();

        return view('courseshow', compact('courses','enrolledIds', 'categories', 'instructors'));
	}

    public function details($id)
    {
        $course = Course::with(['category', 'instructor', 'lessons', 'quizzes.questions', 'assignments', 'announcements.creator', 'forumTopics.user'])->findOrFail($id);

        $isBookmarked = false;
        $completedLessonIds = [];
        $latestAttempts = collect();
        $assignmentSubmissionIds = [];
        $finalQuizPassed = false;
        $isEnrolled = false;
        $certificate = null;
        $courseCompleted = false;

        if (auth()->check() && auth()->user()->role === 'student') {
            $studentId = auth()->id();

            $isBookmarked = Bookmark::where('user_id', $studentId)
                ->where('course_id', $course->id)
                ->exists();

            $completedLessonIds = LessonProgress::where('student_id', $studentId)
                ->where('completed', true)
                ->whereIn('lesson_id', $course->lessons->pluck('id'))
                ->pluck('lesson_id')
                ->toArray();

            $latestAttempts = QuizAttempt::where('student_id', $studentId)
                ->whereIn('quiz_id', $course->quizzes->pluck('id'))
                ->latest('id')
                ->get()
                ->unique('quiz_id')
                ->keyBy('quiz_id');

            $assignmentSubmissionIds = AssignmentSubmission::where('student_id', $studentId)
                ->whereIn('assignment_id', $course->assignments->pluck('id'))
                ->pluck('assignment_id')
                ->toArray();

            $finalQuizPassed = Enrollment::where('student_id', $studentId)
                ->where('course_id', $course->id)
                ->value('final_quiz_passed') ?? false;

            $isEnrolled = Enrollment::where('student_id', $studentId)
                ->where('course_id', $course->id)
                ->exists();

            $courseCompleted = $finalQuizPassed && ($course->lessons->count() === 0 || count($completedLessonIds) >= $course->lessons->count());

            if ($courseCompleted) {
                app(CertificateService::class)->ensureGeneratedForCourseCompletion((int) $studentId, (int) $course->id);
            }

            $certificate = Certificate::where('student_id', $studentId)
                ->where('course_id', $course->id)
                ->first();
        }

        if (auth()->check() && in_array(auth()->user()->role, ['instructor', 'teacher'], true)) {
            $isEnrolled = true;
        }

        return view('coursedetails', compact('course', 'isBookmarked', 'completedLessonIds', 'latestAttempts', 'assignmentSubmissionIds', 'finalQuizPassed', 'isEnrolled', 'courseCompleted', 'certificate'));
    }

	public function myLearning()
	{
        $studentId = auth()->id();

        $enrolledCourses = Course::whereIn('id', function ($query) use ($studentId) {
            $query->select('course_id')
                ->from('enrollments')
                ->where('student_id', $studentId);
        })->with(['category', 'instructor', 'lessons', 'quizzes', 'assignments'])->get();

        $bookmarkedCourses = Course::whereIn('id', function ($query) use ($studentId) {
            $query->select('course_id')
                ->from('bookmarks')
                ->where('user_id', $studentId);
        })->with(['category', 'instructor', 'lessons', 'quizzes', 'assignments'])->get();

        $recentAnnouncements = Announcement::whereIn('course_id', $enrolledCourses->pluck('id'))
            ->with(['course', 'creator'])
            ->latest('published_at')
            ->limit(10)
            ->get();

        $completedByCourse = LessonProgress::join('lessons', 'lessons.id', '=', 'lesson_progress.lesson_id')
            ->where('lesson_progress.student_id', $studentId)
            ->where('lesson_progress.completed', true)
            ->selectRaw('lessons.course_id, count(*) as completed_count')
            ->groupBy('lessons.course_id')
            ->pluck('completed_count', 'lessons.course_id');

        $quizCompletions = QuizAttempt::join('quizzes', 'quizzes.id', '=', 'quiz_attempts.quiz_id')
            ->where('quiz_attempts.student_id', $studentId)
            ->selectRaw('quizzes.course_id, count(distinct quiz_attempts.quiz_id) as attempted_quizzes')
            ->groupBy('quizzes.course_id')
            ->pluck('attempted_quizzes', 'quizzes.course_id');

        $assignmentCompletions = AssignmentSubmission::join('assignments', 'assignments.id', '=', 'assignment_submissions.assignment_id')
            ->where('assignment_submissions.student_id', $studentId)
            ->selectRaw('assignments.course_id, count(distinct assignment_submissions.assignment_id) as submitted_assignments')
            ->groupBy('assignments.course_id')
            ->pluck('submitted_assignments', 'assignments.course_id');

        $finalQuizStatuses = Enrollment::where('student_id', $studentId)
            ->pluck('final_quiz_passed', 'course_id');

        $certificatesByCourse = Certificate::where('student_id', $studentId)
            ->get()
            ->keyBy('course_id');

        $certificateService = app(CertificateService::class);

        $learningProgress = [];
        $trackedCourses = $enrolledCourses->merge($bookmarkedCourses)->unique('id');

        foreach ($trackedCourses as $course) {
            $totalLessons = $course->lessons->count();
            $completedLessons = (int) ($completedByCourse[$course->id] ?? 0);

            $totalQuizzes = $course->quizzes->count();
            $totalAssignments = $course->assignments->count();
            $completedQuizzes = (int) ($quizCompletions[$course->id] ?? 0);
            $completedAssignments = (int) ($assignmentCompletions[$course->id] ?? 0);

            $segments = [];
            if ($totalLessons > 0) {
                $segments[] = $completedLessons / $totalLessons;
            }
            if ($totalQuizzes > 0) {
                $segments[] = $completedQuizzes / $totalQuizzes;
            }
            if ($totalAssignments > 0) {
                $segments[] = $completedAssignments / $totalAssignments;
            }

            $completionPercent = count($segments) > 0
                ? (int) round((array_sum($segments) / count($segments)) * 100)
                : 0;

            $learningProgress[$course->id] = [
                'completed_lessons' => $completedLessons,
                'total_lessons' => $totalLessons,
                'completion_percent' => $completionPercent,
                'completed_quizzes' => $completedQuizzes,
                'total_quizzes' => $totalQuizzes,
                'completed_assignments' => $completedAssignments,
                'total_assignments' => $totalAssignments,
                'final_quiz_passed' => (bool) ($finalQuizStatuses[$course->id] ?? false),
                'course_completed' => (bool) (($finalQuizStatuses[$course->id] ?? false) && ($totalLessons === 0 || $completedLessons >= $totalLessons)),
                'certificate_available' => false,
            ];

            if ($learningProgress[$course->id]['course_completed']) {
                if (!$certificatesByCourse->has($course->id)) {
                    $generated = $certificateService->ensureGeneratedForCourseCompletion((int) $studentId, (int) $course->id);
                    if ($generated) {
                        $certificatesByCourse->put($course->id, $generated);
                    }
                }

                $learningProgress[$course->id]['certificate_available'] = $certificatesByCourse->has($course->id);
            }
        }


        return view('mylearning', compact('enrolledCourses', 'bookmarkedCourses', 'learningProgress', 'recentAnnouncements'));
	}
		public function showAll()
		{ 
			/* $completedLessons = LessonProgress::where('user_id', auth()->id())
			->where('status', 'completed')
			->whereIn('lesson_id', $course->lessons->pluck('id'))
			->count(); */
			$course = Course::get();
        

			return view('welcome', compact('course'));
		}
  public function completeLesson($lessonId)
    {
        LessonProgress::updateOrCreate(
            [
                'student_id' => auth()->id(),
                'lesson_id' => $lessonId,
            ],
            [
                'completed' => true,
                'completed_at' => now(),
            ]
        );

        return back()->with('success', 'Lesson marked as completed.');
}
		
}
