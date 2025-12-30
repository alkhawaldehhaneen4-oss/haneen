<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StudentController;



Route::get('/', function () {
    return view('index');
})->name('index');



Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.post'); 

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');



Route::middleware('auth')->group(function () {

   
    Route::get('/graduation', [StudentController::class, 'graduation'])
        ->name('graduation');

    Route::get('/graduation/project-data', [StudentController::class, 'projectData'])
        ->name('graduation.project.data');

    Route::post('/graduation/project-data', [StudentController::class, 'storeProjectData'])
        ->name('graduation.project.data.store');

    Route::get('/graduation/project-agreement', [StudentController::class, 'projectAgreement'])
        ->name('graduation.project.agreement');

    Route::post('/graduation/project-agreement', [StudentController::class, 'storeProjectAgreement'])
        ->name('graduation.project.agreement.store');

    Route::get('/graduation/project-meeting', [StudentController::class, 'projectMeeting'])
        ->name('graduation.project.meeting');

    Route::post('/graduation/project-meeting', [StudentController::class, 'storeProjectMeeting'])
        ->name('graduation.project.meeting.store');

    Route::get('/graduation/project-proposal', [StudentController::class, 'projectProposal'])
        ->name('graduation.project.proposal');

    Route::post('/graduation/project-proposal', [StudentController::class, 'storeProjectProposal'])
        ->name('graduation.project.proposal.store');

   
    Route::get('/training', [StudentController::class, 'training'])
        ->name('training');

    Route::get('/training/plan', [StudentController::class, 'trainingPlan'])
        ->name('training.plan');

    Route::get('/training/weekly-report', [StudentController::class, 'weeklyReport'])
        ->name('training.weekly.report');

    Route::post('/training/weekly-report', [StudentController::class, 'storeWeeklyReport'])
        ->name('training.weekly.report.store');

    
    Route::get('/lectures', function () {
        return view('lectures.index');
    })->name('lectures');

    Route::get('/lectures/grade-review', [StudentController::class, 'gradeReview'])
        ->name('lectures.grade.review');

    Route::post('/lectures/grade-review', [StudentController::class, 'storeGradeReview'])
        ->name('lectures.grade.review.store');

    Route::get('/lectures/academic-request', [StudentController::class, 'academicRequest'])
        ->name('lectures.academic.request');

    Route::post('/lectures/academic-request', [StudentController::class, 'storeAcademicRequest'])
        ->name('lectures.academic.request.store');

    Route::get('/lectures/another-form', [StudentController::class, 'anotherForm'])
        ->name('lectures.another.form');

    Route::post('/lectures/another-form', [StudentController::class, 'storeAnotherForm'])
        ->name('lectures.another.form.store');
});
