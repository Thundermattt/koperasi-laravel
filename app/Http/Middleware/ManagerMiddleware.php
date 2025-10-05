<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class ManagerMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next): Response
    {
        // if (Session::get('login') && Session::get('level') === 'manager') {
            return $next($request);
        // }
        // if (auth()->check() && auth()->user()->level === 'manager') {
        //     return $next($request);
        // }
        // if (Auth::check() && Auth::user()->level === 'manager') {
        //     return $next($request);
        // }
    
        return redirect('/login')->with('error', 'Akses ditolak.');
    }
}
