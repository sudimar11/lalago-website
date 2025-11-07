<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
use App\Models\VendorUsers;

class ProfileController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
    	if(!isset($_COOKIE['address_name'])) {
    		\Redirect::to('set-location')->send();
		}
		 
        $this->middleware('firebase.auth');
    }
    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */

    public function index()
    {
        // Get user from Firebase session instead of Laravel Auth
        $id = session('user_id');
        $email = session('email');
        
      	return view('users.profile')->with('id',$id);
    }
}
