<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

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
        /* $validated = $request->validate(
            [
                'name' => 'required|string',
                'email' => 'required|email|unique:students,email',
                'mark' => 'required|integer',
                'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120|dimensions:min_width=100,min_height=100'
            ]
        ); */
        $validator = Validator::make($request->all(), [
            'name' => 'required|string',
            'email' => 'required|email|unique:students,email',
            'mark' => 'required|integer',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120|dimensions:min_width=100,min_height=100'
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 422);
        }
        $data = $validator->validated();

        if ($request->hasFile('profile_image')) {
            $data['profile_image'] = $this->uploadImage($request->file('profile_image'));
        }
        //Create the student object
        $student = Student::create($data);
        //Return the object
        if ($student) {

            return response()->json([
                'message' => 'Student created successfully',
                'student' => $student
            ], 201);
        } else {
            return response()->json([
                'message' => 'Student was not created successfully',
                //'student' => $student
            ], status: 400);
        }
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
