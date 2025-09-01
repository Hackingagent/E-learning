<?php

namespace App\Http\Controllers\Instructor\auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use Session;

class AuthController extends Controller
{
    public function showLogin(){
        return view('instructor.auth.login');
    }

    public function login(Request $request){
        // dd($request);

        $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);

        $credentials = $request->only(['email', 'password']);

        if(Auth::guard('instructor')->attempt($credentials)){
            return redirect()->route('instructor.dashboard')->with('success', 'Login Success Welcome Back');
        }else{
            return redirect()->back()->withErrors('Invalid Credentials');
        }

    }

    public function logout(){
        Session::flush();
        Auth::guard('instructor')->logout();

        return redirect()->route('instructor.login');
    }
}
