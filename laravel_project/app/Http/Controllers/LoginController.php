<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LoginController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        if (!isset($_COOKIE['address_name'])) {
            \Redirect::to('set-location')->send();
        }
    }

    public function login()
    {
        if (session('logged_in')) {
            return redirect(route('profile'));
        } else {
            return view('auth.loginuser');
        }
    }

    public function signup()
    {
        if (session('logged_in')) {
            return redirect(route('profile'));
        } else {
            return view('auth.signup');
        }
    }

    public function forgotPassword()
    {
        if (session('logged_in')) {
            return redirect(route('profile'));
        } else {

            return view('auth.forgot_password');
        }
    }
}
