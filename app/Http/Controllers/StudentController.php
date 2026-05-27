<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    public function index()
    {
        return view('students');
    }

    public function store(Request $request)
    {
        $student = Student::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone
        ]);

        return response()->json([
            'status' => 200,
            'message' => 'Student Added Successfully',
            'student' => $student
        ]);
    }


public function fetchStudents()
    {
        $students = Student::all();  //Get all students from database

        return response()->json([
            'students' => $students
        ]);
    }

}