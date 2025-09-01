<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Course;
use Auth;

class DashboardController extends Controller
{
    public function showDashboard(){
        $id =  Auth::guard('instructor')->id();

        $course = Course::where('instructor_id', $id)->count();
        $pending = Course::where('instructor_id', $id)->where('status', 'pending')->count();
        $active = Course::where('instructor_id', $id)->where('status', 'approved')->count();

        return view('instructor.dashboard', compact('course', 'pending', 'active'));
    }
}
