<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin;
use Hash;

class AdminController extends Controller
{
    public function showAdmin() {

        $admins = Admin::all();
        return view('admin.admin', compact('admins'));
    }

    public function registerAdmin(Request $request){
        // dd($request);

        $request->validate([
            'first_name' => 'required',
            'second_name' => 'required',
            'email' => 'required|unique:admins',
            'password'=>'required|confirmed',
            'role' => 'required',
        ]);

        Admin::create([
            'first_name' => $request->first_name,
            'second_name' => $request->second_name,
            'email' => $request->email,
            'tell' => $request->tell,
            'role' => $request->role,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('admin.admin')->with('success', 'Admin Added Successfully');


    }
}
