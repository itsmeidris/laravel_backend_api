<?php

namespace App\Http\Controllers;  // MUST be exactly this

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function getUsers()
    {
        return response()->json(User::all());
    }

    public function getUserById($userId)
    {
        $user = User::find($userId);
        if ($user) return response()->json($user);
        return response()->json(['message' => 'User not found'], 404);
    }
}
