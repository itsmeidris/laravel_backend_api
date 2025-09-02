<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;

class StudentController extends Controller
{

    // Get all students
    public function index()
    {
        return response()->json(
            [
                "success" => true,
                "data" => Student::all()
            ],
            201
        );
    }

    //Create a new student
    public function store(Request $request)
    {
        $validated = $request->validate(
            [
                'name' => 'required|string',
                'email' => 'required|email:unique:students',
                'mark' => 'required|integer',
            ]
        );
        $student = Student::create($validated);
        return response()->json([
            'message' => 'Student created successfully',
            'student' => $student
        ], 201);
    }

    //Get student by ID
    public function show(string $id)
    {
        $student = Student::find($id);
        if (!$student) {
            return response()->json(['message' => 'Student not found'], 404);
        }
        return response()->json([
            'message' => "Student found successfully",
            "student" => $student

        ], 201);
    }

    //Update a student
    public function update(Request $request, string $id)
    {
        $student = Student::find($id);
        if (!$student) {
            return response()->json(['message' => 'Student not found'], 404);
        }
        $validated = $request->validate(
            [
                'name' => 'sometimes|string',
                'email' => 'sometimes|email|unique:users,email,' . $id,
                'mark' => 'nullable|integer',
            ]
        );
        $student->update($validated);
        return response()->json(
            [
                'message' => 'Student updated successfully',
                'student' => $student
            ],
            201
        );
    }

    //Delete a student
    public function destroy(string $id)
    {
        $student = Student::find($id);
        if (!$student) {
            return response()->json(['message' => 'Student not found'], 404);
        }
        $student->delete();
        return response()->json(['message' => 'User deleted successfully'], 201);
    }
}
