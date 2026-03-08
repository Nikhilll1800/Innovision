<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;


class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        
    }

   

    // protected function credentials(Request $request){
    //     Auth::guard('admin')->logout();
    //     Auth::guard('manager')->logout();
    //     Auth::guard('web')->logout();

    //   if(is_numeric($request->get(''))){
    //     return ['mobile'=>$request->get('email'),'password'=>$request->get('password')];
    //   }
    //   elseif (filter_var($request->get('email'), FILTER_VALIDATE_EMAIL)) {
    //     return ['email' => $request->get('email'), 'password'=>$request->get('password')];
    //   }
    //   return ['email' =>'', 'password'=>$request->get('password')];
    // }
}
