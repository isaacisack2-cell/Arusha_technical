<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class student_registration_controller extends Controller
{
    public function student_registration_form(){
        return view('student_registration');
    }
}
