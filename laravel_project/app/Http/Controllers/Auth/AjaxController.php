<?php

/**
 * File name: AjaxController.php
 * Last modified: 2020.06.11 at 16:10:52
 * AjaxController
 * Copyright (c) 2020
 */


namespace App\Http\Controllers\Auth;


use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\VendorUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;
use Prettus\Validator\Exceptions\ValidatorException;


class AjaxController extends Controller
{

    public function checkEmail(Request $request)
    {

        $response = array();

        if (User::where('email', $request->email)->exists()) {
            $response['exist'] = 'yes';
        } else {
            $response['exist'] = 'no';
        }

        return response()->json($response);
    }


    public function setToken(Request $request)
    {
        $userId = $request->userId;
        $uuid = $request->id;
        $password = $request->password;
        // Removed VendorUsers and vendor_users logic
        $user = User::where('email', $request->email)->first();
        if (!$user) {
            $user = User::create([
                'name' => $request->email,
                'email' => $request->email,
                'password' => Hash::make($password),
            ]);
        }
        Auth::login($user, true);
        $data = array();
        if (Auth::check()) {
            $data['access'] = true;
        }
        return $data;
    }

    public function setTokenOLD(Request $request)
    {
        $userId = $request->userId;
        $uuid = $request->id;
        $password = $request->password;
        // Removed VendorUsers and vendor_users logic
        $user = User::where('email', $request->email)->first();
        if (!$user) {
            $user = User::create([
                'name' => $request->email,
                'email' => $request->email,
                'password' => Hash::make($password),
            ]);
        }
        Auth::login($user, true);
        $data = array();
        if (Auth::check()) {
            $data['access'] = true;
        }
        return $data;
    }


    public function logoutOLD(Request $request)
    {


        $user_id = Auth::user()->user_id;

        $user = VendorUsers::where('user_id', $user_id)->first();


        try {

            Auth::logout();
            return redirect('/login');

        } catch (\Exception $e) {

            $this->sendError($e->getMessage(), 401);

        }


        $data1 = array();

        if (!Auth::check()) {

            $data1['logoutuser'] = true;

        }

        return $data1;

    }

    public function logout(Request $request)
    {

        $user_id = Auth::user()->user_id;
        // Removed: $user = VendorUsers::where('user_id', $user_id)->first();
        try {
            Auth::logout();
            return redirect('/login');
        } catch (\Exception $e) {
            $this->sendError($e->getMessage(), 401);
        }

        $data = array();
        if (Auth::check()) {
            $data['logoutuser'] = true;
        }
        return $data;
    }

    public function newRegister(Request $request)
    {
        try {
            $userId = $request->userId;
            $password = $request->password;
            $email = $request->email;
            
            // Check if user already exists
            $user = User::where('email', $email)->first();
            
            if (!$user) {
                // Create new user
                $user = User::create([
                    'name' => $request->firstName . ' ' . $request->lastName,
                    'email' => $email,
                    'password' => Hash::make($password),
                ]);
            } else {
                // User exists, update password if provided
                if ($password) {
                    $user->password = Hash::make($password);
                    $user->name = $request->firstName . ' ' . $request->lastName;
                    $user->save();
                }
            }
            
            // Login the user
            Auth::login($user, true);
            
            $signupdata = array();
            if (Auth::check()) {
                $signupdata['access'] = true;
                $signupdata['message'] = 'Registration successful';
            } else {
                $signupdata['access'] = false;
                $signupdata['message'] = 'Login failed after registration';
            }
            
            return response()->json($signupdata);
            
        } catch (\Exception $e) {
            \Log::error('Registration error: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            
            return response()->json([
                'access' => false,
                'message' => 'Registration failed: ' . $e->getMessage()
            ], 500);
        }
    }


}

