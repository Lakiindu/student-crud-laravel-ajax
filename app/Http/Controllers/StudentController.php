<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller  //controller for handling student related requests
{
    public function index()  //method to load students view
    {
        return view('students');  // return students view
    }

    public function store(Request $request)  //store method to save student data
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

//Method to fetch all students 
public function fetchStudents()
    {
        $students = Student::all();  //Get all students from database

        return response()->json([
            'students' => $students
        ]);
    }

}