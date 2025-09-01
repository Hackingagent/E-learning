<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Auth;

class InstructorAuthMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if(Auth::guard('instructor')->check()){

            $instructor = Auth::guard('instructor')->user();

            if($instructor->isActive){
                return $next($request);
            }

            return redirect()->route('instructor.login')->with('error', "You're account has been suspended. Contact the System Admin");

        }
        return redirect()->route('instructor.login')->with('error', 'Please Login to Access this page');

    }
}
