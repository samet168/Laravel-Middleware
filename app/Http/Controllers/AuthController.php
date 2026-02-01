<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(){
        return view('login');
    }
    public function logout()
    {
        Auth::logout();
        return redirect()->route('auth.login.show');
    }

    public function loginProcess(Request $request){
    
     $Validator =validator::make($request->all(),[
        'email'=>'required',
        'password'=>'required'
        
     ]);
     if($Validator->fails()){
        return redirect()->back()->withInput()->withErrors($Validator);
     }
        $credentials = $request->only('email', 'password');
        if (Auth::guard('user')->attempt($credentials)) {
            $user = Auth::guard('user')->user()->role;
            if($user =='teacher'){
                return redirect()->route('teacher.dashboard');
            }
            if($user =='student'){
                return redirect()->route('student.dashboard');
            }
            return redirect()->intended('dashboard');
        }else{
            return redirect()->back()->with('error', 'Invalid credentials');
        }
     
     

    }

    public function register(){
        return view('register');
    }

        public function registerProcess(Request $request)
        {
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                'password' => 'required',
            ]);

                $user =new user();
                $user->name = $request->name;
                $user->email = $request->email;
                // $user->password = Hash::make($request->password);
                $user->password = bcrypt($request->password);
                // $user->role = 'student';
                $user->save();
            

            return redirect()->back()->with('success', 'Register success');
        }
}

