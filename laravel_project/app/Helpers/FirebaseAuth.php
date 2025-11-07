<?php

namespace App\Helpers;

class FirebaseAuth
{
	/**
	 * Check if user is logged in via Firebase
	 */
	public static function check()
	{
		return session('logged_in', false);
	}

	/**
	 * Get current Firebase user data from session
	 */
	public static function user()
	{
		if (!self::check()) {
			return null;
		}

		return (object) [
			'id' => session('user_id'),
			'firebase_user_id' => session('firebase_user_id'),
			'email' => session('email'),
			'firstName' => session('firstName'),
			'lastName' => session('lastName'),
			'name' => session('name'),
			'profilePicture' => session('profilePicture'),
			'role' => session('role', 'customer'),
		];
	}

	/**
	 * Get user email
	 */
	public static function email()
	{
		return session('email');
	}

	/**
	 * Logout user
	 */
	public static function logout()
	{
		session()->flush();
	}
}

