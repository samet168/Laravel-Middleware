<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardCotroller extends Controller
{
    //
    public function teacherDashboard(){

        return view('teacher');
    }
    public function studentDashboard(){
        return view('student');
    }
    public function dashboard(){
        
        return view('dashboard');
    }
}
