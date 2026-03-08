<?php

namespace App\Http\Middleware;

use App\Providers\RouteServiceProvider;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @param  string|null  ...$guards
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle($request, Closure $next, $guard = null)
    {

        // if (Auth::guard($guard)->check()) {
        //     return redirect(RouteServiceProvider::HOME);
        // }

        // return $next($request);

        switch ($guard) {

            case 'admin':
              if (Auth::guard($guard)->check()) {
                return redirect()->intended(route('admin_dashboard'));
              }
              break;
            
            default:
              if (Auth::guard($guard)->check()) {
                  return redirect()->intended(route('/'));
                  // return redirect('/home');
              }
              break;
          }
          // dd($request);
          return $next($request);
    }
}