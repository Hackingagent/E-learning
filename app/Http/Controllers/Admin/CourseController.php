<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Course;
use Auth;

class CourseController extends Controller
{
    public function showCourses(){

        $courses = Course::all();
        return view('admin.courses', compact('courses'));
    }


    public function approveCourse($id){

        $course = Course::find($id);

        $course->update([
            'status' => 'approved',
            'admin_id' => Auth::guard('admin')->id(),
        ]);


        return redirect()->back()->with('success', 'Course Approved successfully');
    }

    public function declineCourse($id){

        $course = Course::find($id);

        $course->update([
            'status' => 'declined',
            'admin_id' => Auth::guard('admin')->id(),
        ]);


        return redirect()->back()->with('success', 'Course Declined successfully');
    }
}
