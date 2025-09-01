<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Instructor;
use App\Models\Course;
use App\Models\Admin;

class DashboardController extends Controller
{
    public function showDashboard(){
        $instructor = Instructor::count();
        $admin = Admin::count();
        $course = Course::count();

        return view('admin.dashboard', compact('admin', 'course', 'instructor'));
    }
}
