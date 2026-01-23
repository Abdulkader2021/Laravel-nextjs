<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request){

        $data = $request->validate([
            "name" => "required|string",
            "email" => "required|email|unique:users,email",
            "password" => "required|min:6",
        ]);

        $data['password'] = Hash::make($data['password']);

        User::create($data);

        return response()->json([
            'status' => true,
            "message" => "User register successfully"
        ]);

    }

    // Login API
    public function login(Request $request) {

        $data = $request->validate([
            "email" => "required|email",
            "password" => "required",
        ]);


        if(!Auth::attempt($request->only("email", "password"))){
            return response()->json([
                "status" => false,
                "message" => "Invalid Credientials"
            ]);
        }

        $user = Auth::user();

        $token = $user->createToken("myToken")->plainTextToken;

        return response()->json([
            "status" => true,
            "message" => "User logged In",
            "token" => $token
        ]);
    }

    public function profile(){
        $user = Auth::user();
        return response()->json([
            "status" => true,
            "message" => "User profile data",
            "user" => $user
        ]);
    }

    // Logout
    public function logout(){
        Auth::logout();

        return response()->json([
            "status" => true,
            "message" => "User logout successfully"
        ]);
    }
}
