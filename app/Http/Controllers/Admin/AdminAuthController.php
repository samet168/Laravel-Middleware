<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AdminAuthController extends Controller
{

    //
    public function Login(){
        
       return view('Admin.login');
    }

    public function loginProcess(Request $request){
     $Validator =Validator::make($request->all(),[
        'email'=>'required',
        'password'=>'required'
        
     ]);
     if($Validator->fails()){
        return redirect()->back()->withInput()->withErrors($Validator);
     }
         $credentials = $request->only('email', 'password');
        if (Auth::guard('admin')->attempt($credentials)) {
           
         return redirect()->route('admin.dashboard');
        }    

    else{
            return redirect()->back()->with('error', 'Invalid credentials');
        }
    }
public function logout(){
    Auth::guard('admin')->logout(); // យក guard admin
    return redirect()->route('admin.auth.login.show');
}

}
