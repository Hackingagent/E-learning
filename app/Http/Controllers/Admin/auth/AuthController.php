<?php

namespace App\Http\Controllers\Admin\auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use Session;

class AuthController extends Controller
{
    public function showLogin(){
        return view('admin.auth.login');
    }

    public function login(Request $request){
        // dd($request);

        $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);

        $credentials = $request->only(['email', 'password']);

        if(Auth::guard('admin')->attempt($credentials)){
            return redirect()->route('admin.dashboard')->with('success', 'Login Success Welcome Back');
        }else{
            return redirect()->back()->withErrors('Invalid Credentials');
        }

    }

    public function logout(){
        Session::flush();
        Auth::logout();
        return redirect()->route('admin.login');
    }
}
