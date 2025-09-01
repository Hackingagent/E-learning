<?php

namespace App\Http\Controllers\Student\auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use Hash;
use Auth;
use Session;
use App\Notifications\WelcomeUserNotification;

class AuthController extends Controller
{
    public function register(){
        return view('student.auth.register');
    }


    public function login(){
        return view('student.auth.login');
    }

    public function registerPerform (Request $request){

        $request->validate([
            'name' => 'required',
            'email' => 'required | unique:students',
            'password' => 'required|confirmed',

        ]);

        $student = Student::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $student->notify(new WelcomeUserNotification());

        return redirect()->route('student.login')->with('success', 'Account Created Please Login');

    }

    public function loginPerform (Request $request){
        // dd($request);

        $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);


        $credentials = $request->only(['email', 'password']);

        if(Auth::guard('student')->attempt($credentials)){
            return redirect()->route('student.home')->with('success', 'Welcome Back');
        }else{
            return redirect()->back()->withErrors('Invalid Credentials');
        }


    }


    public function logout(){
        Session::flush();
        Auth::logout();
        return redirect()->route('student.login');
    }
}
