<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller {
    function register (Request $request) {
        $data = $request -> validate([
            "name" => "required|string",
            "email" => "required|email|unique:users,email",
            "password" => "required|string|min:6"
        ]);
        $user = User::create($data);
        $token = $user->createToken('api')->plainTextToken;
        return response()->json(['user' => $user, 'token' => $token], 201);
    }
    function login (Request $request) {
        $data = $request -> validate([
            "email" => "required|email",
            "password" => "required|string|min:6"
        ]);
        $user = User::where("email", $data["email"])->first();
        if (!$user || !Hash::check($data['password'], $user->password)) {
            return response()->json(["message" => "Invalid credentials"], 401);
        }
        $token = $user->createToken("auth_token")->plainTextToken;
        return response()->json(["user" => $user, "token" => $token], 201);
    }
}
