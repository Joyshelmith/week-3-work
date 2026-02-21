<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Authenticator extends Controller
{
    public function register(Request $request)
    {
        return response()->json(['message' => 'Register works']);
    }

    public function login(Request $request)
    {
        return response()->json(['message' => 'Login works']);
    }
}