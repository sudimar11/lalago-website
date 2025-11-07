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
        try {
            $userId = $request->userId;
            $uuid = $request->id;
            $email = $request->email;
            $firstName = $request->firstName ?? '';
            $lastName = $request->lastName ?? '';
            $profilePicture = $request->profilePicture ?? '';

            // Log the incoming request for debugging
            \Log::info('setToken called', [
                'email' => $email,
                'userId' => $userId,
                'uuid' => $uuid
            ]);

            // Store Firebase user data in session (not MySQL database)
            session([
                'user_id' => $uuid,
                'firebase_user_id' => $userId,
                'email' => $email,
                'firstName' => $firstName,
                'lastName' => $lastName,
                'name' => trim($firstName . ' ' . $lastName),
                'profilePicture' => $profilePicture,
                'logged_in' => true,
                'role' => 'customer'
            ]);

            \Log::info('User session created', ['firebase_uid' => $uuid, 'email' => $email]);

            $data = array();
            $data['access'] = true;
            $data['message'] = 'Login successful';

            return response()->json($data);

        } catch (\Exception $e) {
            \Log::error('setToken error: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            \Log::error('Request data: ' . json_encode($request->all()));

            return response()->json([
                'access' => false,
                'message' => 'Login failed: ' . $e->getMessage()
            ], 500);
        }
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
                'role_id' => 1, // Default customer role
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
        try {
            // Clear Firebase session
            session()->flush();
            return redirect('/login');
        } catch (\Exception $e) {
            \Log::error('Logout error: ' . $e->getMessage());
            return redirect('/login');
        }
    }

    public function newRegister(Request $request)
    {
        try {
            $userId = $request->userId;
            $email = $request->email;
            $firstName = $request->firstName ?? '';
            $lastName = $request->lastName ?? '';
            $profilePicture = $request->profilePicture ?? '';

            \Log::info('newRegister called', [
                'email' => $email,
                'userId' => $userId
            ]);

            // Store Firebase user data in session (not MySQL database)
            session([
                'user_id' => $userId,
                'firebase_user_id' => $userId,
                'email' => $email,
                'firstName' => $firstName,
                'lastName' => $lastName,
                'name' => trim($firstName . ' ' . $lastName),
                'profilePicture' => $profilePicture,
                'logged_in' => true,
                'role' => 'customer'
            ]);

            $signupdata = array();
            $signupdata['access'] = true;
            $signupdata['message'] = 'Registration successful';

            \Log::info('Registration successful', ['firebase_uid' => $userId, 'email' => $email]);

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

