<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\InstructorController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\auth\AuthController;

Route::prefix('admin')->group( function() {

    Route::get('login', [AuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/login-admin', [AuthController::class, 'login'])->name('admin.login.perform');


    Route::group(['middleware' => ['adminAuthenticate']], function(){
        Route::get('dashboard', [DashBoardController::class, 'showDashboard'])->name('admin.dashboard');

        //Managing Instructor Routes
        Route::get('/instructor', [InstructorController::class, 'showInstructor'])->name('admin.instructor');
        Route::post('/register-instructor', [InstructorController::class, 'registerInstructor'])->name('admin.register.instructor');
        Route::put('/suspend-instructor/{id}', [InstructorController::class, 'suspendInstructor'])->name('admin.instructor.suspend');
        Route::put('/restore-instructor/{id}', [InstructorController::class, 'restoreInstructor'])->name('admin.instructor.restore');


        // Managing Admin Route
        Route::get('/admin', [AdminController::class, 'showAdmin'])->name('admin.admin')->middleware('isSuper');
        Route::post('/register-admin', [AdminController::class, 'registerAdmin'])->name('admin.register')->middleware('isSuper');


        Route::get('logout', [AuthController::class, 'logout'])->name('admin.logout');


        //Courses ROutes
        Route::get('courses', [CourseController::class, 'showCourses'])->name('admin.course');
        Route::put('approve-course/{id}', [CourseController::class, 'approveCourse'])->name('admin.approve.course');
        Route::put('decline-courses/{id}', [CourseController::class, 'declineCourse'])->name('admin.decline.course');


    });




});