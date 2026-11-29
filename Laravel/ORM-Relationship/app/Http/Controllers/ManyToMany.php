<?php

namespace App\Http\Controllers;


use App\Models\Course;
use App\Models\Student;
use Illuminate\Http\Request;

class ManyToMany extends Controller
{
    public function getstudents(){
        $students = Student::with('courses')->get();
      
        return view('ManyToMany.Student', compact('students'));
    }
    public function getcourses(){
        $courses = Course::with('students')->get();
        
        return view('ManyToMany.course', compact('courses'));
    }
}
