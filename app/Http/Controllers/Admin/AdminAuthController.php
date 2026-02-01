<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAuthController extends Controller
{

    //
    public function Login(){
        
        return view('admin.login');
    }
    public function loginProcess(){

    }
    public function logout(){
        Auth::logout();
        return redirect()->route('admin.auth.login.show');
    }
}
