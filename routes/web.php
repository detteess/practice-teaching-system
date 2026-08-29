<?php

use Illuminate\Support\Facades\Route;

// Controllers
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\CEDDashboardController;
use App\Http\Controllers\ChairpersonDashboardController;
use App\Http\Controllers\CoordinatorDashboardController;
use App\Http\Controllers\DeanDashboardController;
use App\Http\Controllers\DeploymentController;
use App\Http\Controllers\EvaluationController;
use App\Http\Controllers\EvaluationCriteriaController;
use App\Http\Controllers\EvaluationScoreController;
use App\Http\Controllers\PartnerSchoolController;
use App\Http\Controllers\RequirementController;
use App\Http\Controllers\RequirementSubmissionController;
use App\Http\Controllers\StudentDashboardController;
use App\Http\Controllers\StudentDeploymentController;
use App\Http\Controllers\StudentEvaluationController;
use App\Http\Controllers\StudentTeacherController;
use App\Http\Controllers\TeacherAssignmentController;
use App\Http\Controllers\TeacherAvailabilityController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\TeacherDashboardController;
use App\Http\Controllers\TeacherEvaluationController;


/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
})->name('home');


/*
|--------------------------------------------------------------------------
| Super Admin Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:super_admin'])->group(function () {

    Route::get(
        '/admin/dashboard',
        [AdminDashboardController::class, 'index']
    )->name('admin.dashboard');

    Route::resource(
        'student-teachers',
        StudentTeacherController::class
    );

    Route::resource(
        'teachers',
        TeacherController::class
    );

    Route::resource(
        'partner-schools',
        PartnerSchoolController::class
    );

    Route::resource(
        'requirements',
        RequirementController::class
    );

    Route::resource(
        'requirement-submissions',
        RequirementSubmissionController::class
    );

    Route::resource(
        'deployments',
        DeploymentController::class
    );

    Route::resource(
        'evaluation-criteria',
        EvaluationCriteriaController::class
    );

    Route::resource(
        'evaluations',
        EvaluationController::class
    );

    Route::get(
        '/evaluation-scores/create/{evaluation?}',
        [EvaluationScoreController::class, 'create']
    )->name('evaluation-scores.create');

    Route::resource(
        'evaluation-scores',
        EvaluationScoreController::class
    )->except([
        'create',
    ]);

});


/*
|--------------------------------------------------------------------------
| Practice Teaching Coordinator Routes
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'role:practice_teaching_coordinator'
])->group(function () {

    Route::get(
        '/coordinator/dashboard',
        [CoordinatorDashboardController::class, 'index']
    )->name('coordinator.dashboard');

    Route::resource(
        'student-teachers',
        StudentTeacherController::class
    );

    Route::resource(
        'teachers',
        TeacherController::class
    );

    Route::resource(
        'partner-schools',
        PartnerSchoolController::class
    );

    Route::resource(
        'requirements',
        RequirementController::class
    );

    Route::resource(
        'requirement-submissions',
        RequirementSubmissionController::class
    );

    Route::resource(
        'deployments',
        DeploymentController::class
    );

    Route::resource(
        'evaluation-criteria',
        EvaluationCriteriaController::class
    );

    Route::resource(
        'evaluations',
        EvaluationController::class
    );

    Route::get(
        '/evaluation-scores/create/{evaluation?}',
        [EvaluationScoreController::class, 'create']
    )->name('evaluation-scores.create');

    Route::resource(
        'evaluation-scores',
        EvaluationScoreController::class
    )->except([
        'create',
    ]);

});


/*
|--------------------------------------------------------------------------
| View-Only Executive / Academic Roles
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'role:campus_executive_director'
])->group(function () {

    Route::get(
        '/ced/dashboard',
        [CEDDashboardController::class, 'index']
    )->name('ced.dashboard');

    Route::get(
        '/ced/student-teachers',
        [StudentTeacherController::class, 'index']
    )->name('ced.student-teachers.index');

    Route::get(
        '/ced/teachers',
        [TeacherController::class, 'index']
    )->name('ced.teachers.index');

    Route::get(
        '/ced/partner-schools',
        [PartnerSchoolController::class, 'index']
    )->name('ced.partner-schools.index');

    Route::get(
        '/ced/deployments',
        [DeploymentController::class, 'index']
    )->name('ced.deployments.index');

    Route::get(
        '/ced/evaluations',
        [EvaluationController::class, 'index']
    )->name('ced.evaluations.index');

});


Route::middleware([
    'auth',
    'role:department_chairperson'
])->group(function () {

    Route::get(
        '/chairperson/dashboard',
        [ChairpersonDashboardController::class, 'index']
    )->name('chairperson.dashboard');

    Route::get(
        '/chairperson/student-teachers',
        [StudentTeacherController::class, 'index']
    )->name('chairperson.student-teachers.index');

    Route::get(
        '/chairperson/teachers',
        [TeacherController::class, 'index']
    )->name('chairperson.teachers.index');

    Route::get(
        '/chairperson/partner-schools',
        [PartnerSchoolController::class, 'index']
    )->name('chairperson.partner-schools.index');

    Route::get(
        '/chairperson/deployments',
        [DeploymentController::class, 'index']
    )->name('chairperson.deployments.index');

    Route::get(
        '/chairperson/evaluations',
        [EvaluationController::class, 'index']
    )->name('chairperson.evaluations.index');

});


Route::middleware([
    'auth',
    'role:department_dean'
])->group(function () {

    Route::get(
        '/dean/dashboard',
        [DeanDashboardController::class, 'index']
    )->name('dean.dashboard');

    Route::get(
        '/dean/student-teachers',
        [StudentTeacherController::class, 'index']
    )->name('dean.student-teachers.index');

    Route::get(
        '/dean/teachers',
        [TeacherController::class, 'index']
    )->name('dean.teachers.index');

    Route::get(
        '/dean/partner-schools',
        [PartnerSchoolController::class, 'index']
    )->name('dean.partner-schools.index');

    Route::get(
        '/dean/deployments',
        [DeploymentController::class, 'index']
    )->name('dean.deployments.index');

    Route::get(
        '/dean/evaluations',
        [EvaluationController::class, 'index']
    )->name('dean.evaluations.index');

});


/*
|--------------------------------------------------------------------------
| Student Teacher Routes
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'role:student_teacher'
])->prefix('student')->group(function () {

    Route::get(
        '/dashboard',
        [StudentDashboardController::class, 'index']
    )->name('student.dashboard');

    Route::get(
        '/deployment',
        [StudentDeploymentController::class, 'show']
    )->name('student.deployment.show');

    Route::get(
        '/evaluations',
        [StudentEvaluationController::class, 'index']
    )->name('student.evaluations.index');

    Route::get(
        '/evaluations/{evaluation}',
        [StudentEvaluationController::class, 'show']
    )->name('student.evaluations.show');

});


/*
|--------------------------------------------------------------------------
| Teacher Routes
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'role:teacher'
])->prefix('teacher')->group(function () {

    Route::get(
        '/dashboard',
        [TeacherDashboardController::class, 'index']
    )->name('teacher.dashboard');

    Route::get(
        '/assignments',
        [TeacherAssignmentController::class, 'index']
    )->name('teacher.assignments.index');

    Route::get(
        '/assignments/{deployment}',
        [TeacherAssignmentController::class, 'show']
    )->name('teacher.assignments.show');

    Route::get(
        '/availability',
        [TeacherAvailabilityController::class, 'edit']
    )->name('teacher.availability.edit');

    Route::put(
        '/availability',
        [TeacherAvailabilityController::class, 'update']
    )->name('teacher.availability.update');

    Route::get(
        '/evaluations',
        [TeacherEvaluationController::class, 'index']
    )->name('teacher.evaluations.index');

    Route::get(
        '/evaluations/{evaluation}',
        [TeacherEvaluationController::class, 'show']
    )->name('teacher.evaluations.show');

});


/*
|--------------------------------------------------------------------------
| Authenticated Profile Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get(
        '/profile',
        [ProfileController::class, 'edit']
    )->name('profile.edit');

    Route::patch(
        '/profile',
        [ProfileController::class, 'update']
    )->name('profile.update');

    Route::delete(
        '/profile',
        [ProfileController::class, 'destroy']
    )->name('profile.destroy');

});


/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/

require __DIR__ . '/auth.php';