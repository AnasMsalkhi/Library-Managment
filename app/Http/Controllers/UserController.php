<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    public function login(Request $request){
        $request->validate([
         'email'=>'required|email',
         'password'=>'required|string'
      ]);
      if(!Auth::attempt($request->only('email','password')))
         return response()->json([
            'message'=>'invalid password or email',
         ],401);
      
     $user=User::where('email',$request->email)->FirstOrFail();
     $token=$user->createToken('user_token')->plainTextToken;
     return response()->json([
      'message'=>'login',
      'token'=>$token
     ],200);
    }
    public function logout(Request $request){
      $request->user()->currentAccessToken()->delete();
      return response()->json([
         'message'=>'done'
      ],204);

}
}
