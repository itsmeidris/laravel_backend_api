<?php

use App\Http\Controllers\PlayerController;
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
//Route::apiResource('students', controller: StudentController::class);

// Additional image-specific routes
Route::post('/students/{id}/image', [StudentController::class, 'uploadProfileImage']);
Route::get('/students', action: [StudentController::class, 'index']);
Route::get('/students/{id}', action: [StudentController::class, 'show']);

Route::post('/students/register', [StudentController::class, 'register']);
Route::post('/students/login', [StudentController::class, 'login']);

//Players API routes
Route::get('/players', [PlayerController::class, 'index']);
Route::post('/players/register', [PlayerController::class, 'register']);
Route::post('/players/login', [PlayerController::class, 'login']);
