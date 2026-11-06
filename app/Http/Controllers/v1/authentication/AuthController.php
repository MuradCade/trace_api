<?php

namespace App\Http\Controllers\v1\authentication;

use App\Models\User;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController
{
    use ApiResponse;

    public function register(Request $request)
    {

        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required'
        ]);

        //create the new user
        $user_exist = User::where('email', $request->email)->exists();
        if ($user_exist) {
            $this->error('The email has already been taken.', 422);
        }
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return $this->ok('Account Created Successfully');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'password' => 'required'
        ]);

        // if authentication for user failed
        if (!Auth::attempt($request->only('email', 'password'))) {
            return $this->error('Invalid Crendentials', 401);
        }
        $user = User::firstWhere('email', $request->email);
        return $this->ok(
            "Authenticated",
            [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'token' => $user->createToken('Api token for' . $user->email)->plainTextToken
            ]
        );
    }
}
