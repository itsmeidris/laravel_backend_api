<?php

namespace App\Http\Controllers;

use App\Models\Player;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PlayerController extends Controller
{

    public function index()
    {
        return response()->json([
            "success" => true,
            "data" => Player::all()
        ], 201);
    }
    public function register(Request $request)
    {
        $data = $request->validate([
            'player_name' => 'required|string|max:255',
            'player_email' => 'required|string|email|unique:players,player_email',
            'password' => 'required|string|min:6',
        ]);

        $data['password'] = Hash::make($data['password']);

        $player = Player::create($data);

        return response()->json([
            'message' => 'Player created successfully',
            'player' => $player
        ], 201);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'player_email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        if (!Auth::guard('player')->attempt($credentials)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid credentials'
            ], 401);
        }

        $player = Auth::guard('player')->user();
        $token = $player->createToken('api_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'player' => $player,
            'token' => $token
        ]);
    }
}
