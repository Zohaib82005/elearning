<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\ProgressController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\BookmarkController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\ForumController;
use App\Http\Controllers\LessonCommentController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\CertificateController;
 
  
    //return view('welcome');
	 Route::get('/', [CourseController::class, 'showAll']);
 
 
    Route::get('/dashboard', [CourseController::class, 'showAll'])->middleware(['auth', 'verified'])->name('dashboard');
 



require __DIR__.'/auth.php';

Route::middleware(['auth','role:instructor,teacher'])->group(function(){
   Route::get('course/create', [CourseController::class, 'create']);
   Route::post('/courses/store', [CourseController::class,'store']);
   Route::get('course/edit/{id}', [CourseController::class, 'edit']);
   Route::post('/course/update/{id}', [CourseController::class,'update']);
   Route::get('course/destroy/{id}', [CourseController::class, 'destroy']);

   Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
   Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
   Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

   Route::get('/courses/{course}/lessons/create', [LessonController::class, 'create'])->name('lessons.create');
   Route::post('/courses/{course}/lessons', [LessonController::class, 'store'])->name('lessons.store');
   Route::get('/courses/{course}/lessons/{lesson}/edit', [LessonController::class, 'edit'])->name('lessons.edit');
   Route::post('/courses/{course}/lessons/{lesson}/update', [LessonController::class, 'update'])->name('lessons.update');

   Route::get('/courses/{courseId}/quizzes/create', [QuizController::class, 'create'])->name('quizzes.create');
   Route::post('/courses/{courseId}/quizzes', [QuizController::class, 'store'])->name('quizzes.store');

   Route::get('/courses/{courseId}/assignments/create', [AssignmentController::class, 'create'])->name('assignments.create');
   Route::post('/courses/{courseId}/assignments', [AssignmentController::class, 'store'])->name('assignments.store');
   Route::get('/assignments/{assignment}/submissions', [AssignmentController::class, 'submissions'])->name('assignments.submissions');
   Route::post('/assignment-submissions/{submission}/grade', [AssignmentController::class, 'grade'])->name('assignments.grade');

   Route::get('/courses/{courseId}/announcements/create', [AnnouncementController::class, 'create'])->name('announcements.create');
   Route::post('/courses/{courseId}/announcements', [AnnouncementController::class, 'store'])->name('announcements.store');
});
   
Route::middleware(['auth'])->group(function(){
   Route::get('/courses/search', [CourseController::class, 'search'])->name('courses.search');
    // Profile - All users
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Course view - All users
   Route::get('/courses/details/{id}', [CourseController::class,'details'])->name('courses.details');
   Route::get('course/show', [CourseController::class, 'show'])->name('courses.show');
    
    // Search - All users
    Route::get('/search', [SearchController::class,'search']);
   Route::get('/quizzes/{quiz}', [QuizController::class, 'show'])->name('quizzes.show');
   Route::get('/assignments/{assignment}', [AssignmentController::class, 'show'])->name('assignments.show');
   Route::get('/courses/{courseId}/forum', [ForumController::class, 'index'])->name('forums.index');
   Route::post('/courses/{courseId}/forum/topics', [ForumController::class, 'storeTopic'])->name('forums.topics.store');
   Route::get('/forum/topics/{topicId}', [ForumController::class, 'show'])->name('forums.topics.show');
   Route::post('/forum/topics/{topicId}/replies', [ForumController::class, 'storeReply'])->name('forums.replies.store');
   Route::get('/lessons/{lessonId}/comments', [LessonCommentController::class, 'index'])->name('lessons.comments.index');
   Route::post('/lessons/{lessonId}/comments', [LessonCommentController::class, 'store'])->name('lessons.comments.store');
});


/* =======================
   STUDENT ROUTES
======================= */
Route::middleware(['auth','role:student'])->group(function(){
   Route::post('/course/enroll/{id}', [EnrollmentController::class, 'enroll']) ;
    Route::post('/enroll/{courseId}', [EnrollmentController::class,'enroll']);
    Route::post('/lesson/complete/{lessonId}', [ProgressController::class,'complete']);
   Route::post('/bookmarks/{courseId}', [BookmarkController::class, 'store'])->name('bookmarks.store');
   Route::delete('/bookmarks/{courseId}', [BookmarkController::class, 'destroy'])->name('bookmarks.destroy');
   Route::get('/my-learning', [CourseController::class, 'myLearning'])->name('my-learning.index');
   Route::post('/quizzes/{quiz}/submit', [QuizController::class, 'submit'])->name('quizzes.submit');
   Route::get('/quiz-attempts/{attempt}/result', [QuizController::class, 'result'])->name('quizzes.results');
   Route::post('/assignments/{assignment}/submit', [AssignmentController::class, 'submit'])->name('assignments.submit');
   Route::get('/courses/{courseId}/certificate/download', [CertificateController::class, 'download'])->name('certificates.download');

});


/* =======================
   INSTRUCTOR ROUTES
======================= */
//Route::middleware(['auth','role:instructor'])->group(function(){
    //Route::get('course/create', [CourseController::class, 'create']);
    //Route::get('course/edit/{id}', [CourseController::class, 'edit']);
   // Route::post('/courses/store', [CourseController::class,'store']);
	 //Route::post('/course/update/{id}', [CourseController::class,'update']);
	//Route::get('course/destroy/{id}', [CourseController::class, 'destroy']);
  // Route::post('/course/enroll/{id}', [EnrollmentController::class, 'enroll']) ;

//});

/* =======================
   ADMIN ROUTES
======================= */
Route::middleware(['auth','role:admin'])->group(function(){
   Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
   Route::get('/admin/allusers', [AdminController::class, 'getallusers']);
   Route::get('/admin/approve/{id}', [AdminController::class,'approve']);
   Route::get('/admin/reject/{id}', [AdminController::class,'reject']);
   Route::get('/admin/courses/monitor', [AdminController::class, 'monitorCourses'])->name('admin.courses.monitor');
   Route::delete('/admin/courses/{course}', [AdminController::class, 'deleteCourse'])->name('admin.courses.delete');
   Route::delete('/admin/forum-topics/{topic}', [AdminController::class, 'deleteForumTopic'])->name('admin.forum-topics.delete');
   Route::delete('/admin/forum-replies/{reply}', [AdminController::class, 'deleteForumReply'])->name('admin.forum-replies.delete');
   Route::delete('/admin/lesson-comments/{comment}', [AdminController::class, 'deleteLessonComment'])->name('admin.lesson-comments.delete');
   Route::delete('/admin/announcements/{announcement}', [AdminController::class, 'deleteAnnouncement'])->name('admin.announcements.delete');
   Route::delete('/admin/quizzes/{quiz}', [AdminController::class, 'deleteQuiz'])->name('admin.quizzes.delete');
   Route::delete('/admin/assignments/{assignment}', [AdminController::class, 'deleteAssignment'])->name('admin.assignments.delete');
});