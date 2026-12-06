<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function admin(){
        return view("admin.index");
    }

    public function instructor(){
        return view("instructor.index");
    }

    public function student(){
        return view("student.index");
    }
}