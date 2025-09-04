<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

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
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|unique:students,email',
            'password' => 'required|string|min:6',
            'mark' => 'nullable|integer',
            'profile_image' => 'nullable|image'
        ]);

        $data['password'] = Hash::make($data['password']);
        if ($request->hasFile('profile_image')) {
            $data['profile_image'] = $this->uploadImage($request->file('profile_image'));
        }
        $student = Student::create($data);

        return response()->json([
            'message' => 'Student created successfully',
            'student' => $student
        ], 201);
    }


    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        $student = Student::where('email', $credentials['email'])->first();

        if (!$student || !Hash::check($credentials['password'], $student->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid credentials'
            ], 401);
        }

        // Create token
        $token = $student->createToken('api_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'student' => $student,
            'token' => $token
        ]);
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

        ], 200);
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
                //Sometimes means that if the field does not exists , laravel skips it 
                //Nullable ,the field must exist but the value can be empty
                'name' => 'sometimes|string',
                'email' => 'sometimes|email|unique:users,email,' . $id,
                'mark' => 'nullable|integer',
            ]
        );
        if ($request->hasFile('profile_image')) {
            $data['profile_image'] = $this->uploadImage($request->file('profile_image'));
        }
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

    //Sign-in as a student
    // Private method to handle image upload
    private function uploadImage($file)
    {
        $filename = 'student_' . time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
        //$path = 'student_images/' . $filename;

        // Store the file
        $path = $file->storeAs('student_images', $filename, 'public');


        return $path;
    }
}
