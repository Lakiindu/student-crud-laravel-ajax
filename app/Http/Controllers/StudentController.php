<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller  // controller for handling student related requests
{

    // method to load students view
    public function index()
    {
        return view('students');  // return students view
    }

    // store method to save student data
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

    // Method to fetch all students
    public function fetchStudents()
    {

        // Get all students from database
        $students = Student::all();


        return response()->json([

            'students' => $students
        ]);
    }

    // Method to edit student data
    public function edit($id)
    {

        // Find student using ID
        $student = Student::find($id);


        return response()->json([

            'student' => $student
        ]);
    }

    // Method to update student data
    public function update(Request $request, $id)
{
    $student = Student::find($id);  // Find student by ID

    $student->name = $request->name;  // Update name
    $student->email = $request->email;  // Update email
    $student->phone = $request->phone;  // Update phone

    $student->save(); // Save updated student data to database

    return response()->json([
        'status' => 200,
        'message' => 'Student Updated Successfully'
    ]);
}

// Method to delete student data
public function delete($id)
{
    $student = Student::find($id);

    $student->delete();

    return response()->json([
        'status' => 200,
        'message' => 'Student Deleted Successfully'
    ]);
}

}