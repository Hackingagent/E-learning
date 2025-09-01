<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Course;
use Auth;
use App\Notifications\NewEnrollmentNotification;

class CoursesController extends Controller
{
    public function showCourses () {

        $courses = Course::all();

        return view('student.courses', compact('courses'));
    }

    public function enroll ($id){

        $student = Auth::guard('student')->user();

        $student->courses()->attach($id);

        $course = Course::find($id);

        $course->instructor->notify(new NewEnrollmentNotification($course, $student));


        return redirect()->back()->with('success', 'Enrolled Successfully');
    }

    public function myCourses () {

        $student = Auth::guard('student')->user();

        $courses = $student->courses;

        // dd($courses);

        return view('student.mycourse', compact('courses'));
    }

    public function courseDetails ($id){

        $course = Course::find($id);

        return view('student.course-details', compact('course'));
    }
}
