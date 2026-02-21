<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Authcontroller extends Controller
{
    public function register(Request $request)
    {
    $validated = $request->validate([
        'name'=>'required|string|max:40',
        'email'=>'required|email|unique:users,email',
        'password'=>'required|string|min:4|max:15|confirmed',
       'user_image'=>'nullable|string|max:255|mime:jpeg,png,jpg'
    ]);

    $user = new User();
    $user->name = $validated['name'];
    $user->email = $validated['email'];
    $user->password = Hash ::make($validated['password']);

    try{
        $user->save();
        return response()->json($user);
    }
    catch(Exception $exception){
        return response()->json([
            'error'=>'Registration Failed!',
            'message'=>$exception->getMessage()
        ]);
        } 
    }  
    public function login(Request $request){
        $validated = $request->validate([
        'email'=>'required|email|unique:users,email',
        'password'=>'required|string|min:4|max:15|confirmed',
        ]);

       $user = User::where('email', $validated['email'])->first();

if (!$user || !Hash::check($validated['password'], $user->password)) {
    throw ValidationException::withMessages([
        'email' => ['Invalid Credentials']
    ]);
}


    $token = $user->createToken("auth-token")->plainTextToken;

    return reponse()->json([
         'message'=>'Login Succesful!',
        'token'=>$token,
        'user'=>$user,
    ], 201);
    }
    public function logout(Request $request){
    $request->user()->currentAccessToken()->delete();
    return response()->json('Logout Successful.');
    }
}  