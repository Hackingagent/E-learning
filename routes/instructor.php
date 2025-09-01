<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Instructor\CourseController;
use App\Http\Controllers\Instructor\DashboardController;
use App\Http\Controllers\Instructor\auth\AuthController;


Route::prefix('instructor')->group( function() {

    //Authentication Routes
    Route::get('login', [AuthController::class, 'showLogin'])->name('instructor.login');
    Route::post('login-perform', [AuthController::class, 'login'])->name('instructor.login.perform');


    Route::group(['middleware' => ['instructorAuthenticate']], function(){
        Route::get('dashboard', [DashboardController::class, 'showDashboard'])->name('instructor.dashboard');

        //Courses Routes
        Route::get('courses', [CourseController::class, 'showCourses'])->name('instructor.courses');
        Route::post('create-course', [CourseController::class, 'createCourse'])->name('instructor.create.course');
        Route::put('edit-course/{id}', [CourseController::class, 'editCourse'])->name('instructor.edit.course');
        Route::delete('delete-course/{id}', [CourseController::class, 'deleteCourse'])->name('instructor.delete.course');

        Route::get('course-material/{id}', [CourseController::class, 'showCourseMaterial'])->name('instructor.course.material');
        Route::post('upload-material/{id}', [CourseController::class, 'uploadMaterial'])->name('instructor.material.upload');
        Route::delete('delete-material/{id}', [CourseController::class, 'deleteMaterial'])->name('instructor.material.delete');


        Route::get('logout', [AuthController::class, 'logout'])->name('instructor.logout');




    });


});


