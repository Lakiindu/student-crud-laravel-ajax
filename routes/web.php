<?php

use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {  // route for the home page
    return view('welcome');  
});

Route::get('/students', [StudentController::class, 'index']);

Route::post('/students', [StudentController::class, 'store']);

Route::get('/fetch-students', [StudentController::class, 'fetchStudents']);

Route::get('/edit-student/{id}', [StudentController::class, 'edit']);

Route::put('/update-student/{id}', [StudentController::class, 'update']);

Route::delete('/delete-student/{id}', [StudentController::class, 'delete']);