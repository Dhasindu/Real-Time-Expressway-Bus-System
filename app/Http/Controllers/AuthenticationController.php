<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\UserAuthentication;
class AuthenticationController extends Controller
{
    public function dashboard(){
        return view("dashboard");
    }
    public function login(){
        
        return view("auth.login");

    }

   public function loginvalidation(request $request){
         $request->validate([
            'username'=>'required|string',
            'upassword'=>'required|string',
            
         ],[
            'username.required'=>' name field is required',
            'upassword.required'=>'password field is required'
         ]);
        //checking whether user information is exsit or not  
       $user =UserAuthentication::where('username',$request->username)->first();

       //checking username ,user entered password to db passwrod and usertype 
       if (!$user) {
        return redirect()->back()->with('error', 'Invalid credentials');
        }

       if ($user && Hash::check($request->upassword, $user->Upassword) && ($request->input('role') === $user->UserType)){ 
        
        Auth::login($user);//if All condition are correct creating a session

        if ($user->UserType == 'Passenger') {
            return redirect()->route('passenger.dashboard')->with('success','Logged in successfully');
        } 
        elseif ($user->UserType == 'Driver') {
            return redirect()->route('driver.dashboard')->with('success','Logged in successfully');
        } 
        elseif ($user->UserType == 'Owner') {
            return redirect()->route('Owner.dashboard')->with('success','Logged in successfully');
        } 

        
       }
       else{
         return redirect()->back()->with('error', 'Invalid credentials');
         
       }


   }

public function logout()
    {
        Auth::logout();
        return redirect()->route('auth.login')->with('success', 'Logged out successfully');
    }

}
