<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Instructor;
use Hash;
use Auth;

class InstructorController extends Controller
{
    public function showInstructor (){

        $instructors = Instructor::all();

        return view('admin.instructor', compact('instructors'));
    }

    public function registerInstructor(Request $request){
        // dd($request);

        $request->validate([
            'first_name' => 'required',
            'second_name' => 'required',
            'email' => 'required|unique:instructors',
            'tell' => 'required',
            'password' => 'required|confirmed',
        ]);

        Instructor::create([
            'first_name' => $request->first_name,
            'second_name' => $request->second_name,
            'email' => $request->email,
            'tell' => $request->tell,
            'password' => Hash::make($request->password),
            'admin_id' => Auth::guard('admin')->id(),
        ]);

        return redirect()->back()->with('success', 'Instructor Added Successfully');

    }

    public function suspendInstructor($id){

        $instructor = Instructor::find($id);

        // dd($instructor);

        $instructor->update([
            'isActive' => 0,
        ]);

        return redirect()->back()->with('success', 'Instructor Suspended Successfully');
    }

    public function restoreInstructor($id){

        $instructor = Instructor::find($id);

        // dd($instructor);

        $instructor->update([
            'isActive' => 1,
        ]);

        return redirect()->back()->with('success', 'Instructor Account Restored Successfully');
    }

}
