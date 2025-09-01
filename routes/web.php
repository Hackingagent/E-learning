<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Instructor\CourseController;
use App\Models\Course;


Route::get('/', function () {

    $courses = Course::orderBy('created_at', 'desc')->take(3)->get();

    return view('student.home', compact('courses'));

})->name('student.home');

include 'instructor.php';
include 'admin.php';
include 'student.php';


