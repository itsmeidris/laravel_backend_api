<?php

use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Models\Student;

//Users
Route::get('/users', [UserController::class, 'getUsers']);
Route::get('/users/{userId}', [UserController::class, 'getUserById']);

//Students
//This single line automatically get the appropriate HTTP method.
//Laravel automatically maps HTTP methods + URL patterns to specific controller methods.
Route::apiResource('students', controller: StudentController::class);

// Additional image-specific routes
Route::post('/students/{id}/image', [StudentController::class, 'uploadProfileImage']);
