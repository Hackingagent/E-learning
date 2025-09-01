<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Student\auth\AuthController;
use App\Http\Controllers\Student\CoursesController;


Route::prefix('student')->group( function() {

    Route::get('login', [AuthController::class, 'login'])->name('student.login');
    Route::get('register', [AuthController::class, 'register'])->name('student.register');

    Route::post('register-perform', [AuthController::class, 'registerPerform'])->name('student.register.perform');
    Route::post('login-perform', [AuthController::class, 'loginPerform'])->name('student.login.perform');

    Route::group(['middleware' => ['studentAuthenticate']], function(){

        Route::get('logout', [AuthController::class, 'logout'])->name('student.logout');


        Route::get('my-courses', [CoursesController::class, 'myCourses'])->name('student.my.courses');
        Route::get('enroll/{id}', [CoursesController::class, 'enroll'])->name('student.enroll');
        Route::get('course-details/{id}', [CoursesController::class, 'courseDetails'])->name('student.course.details');
    });

    //Courses routes
    Route::get('courses', [CoursesController::class, 'showCourses'])->name('student.courses');


});