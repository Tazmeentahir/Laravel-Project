<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\API\BaseController as BaseController;

class AuthController extends BaseController
{
    public function signup(request $request){
    $validateuser = validator::make(
        $request->all(),
        [
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required',
        ]
    );
    if($validateuser->fails()){
        return $this-> sendError('validation error', $validateuser->errors());
    }
    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => $request->password,
    ]);

        return $this-> sendresponse($user, 'User created successfully');
    }
    public function login(Request $request){
        $validateuser = validator::make(
            $request->all(),
            [
                'email' => 'required|email',
                'password' => 'required',
            ]
        );
        if($validateuser->fails()){
            return $this-> sendError('validation error', $validateuser->errors());
        }
       if(Auth::attempt ([ 'email' => $request->email, 'password' => $request->password,])){
        $authuser=Auth::user();
         return response()->json([
        'status' => true,
        'token' => Auth::user()->createToken('API Token')->plainTextToken,
        'token_type' => 'Bearer',
    ], 201);
         }
         else{
          return $this-> sendError('Email & Password does not match with our record.');
         }

    }
    public function logout(Request $request){
        $user = $request->user();
        $user->tokens()->delete();

        return $this-> sendresponse($user, 'User logged out successfully');

    }
}
