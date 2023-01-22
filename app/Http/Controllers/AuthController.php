<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Mail\NotificationMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Auth\Events\Registered;

class AuthController extends Controller
{
    public function register(Request $request) {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users|ends_with:@hof-university.de',
            'password' => 'required|string|min:8',
            'faculty' => 'required|string|min:1|max:64'
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()], 400);
        }

        $validated = $validator->validated();
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'faculty' => $validated['faculty'],
            'email_notifications' => false,
            'is_professor' => false,
            'is_pending' => true,
            'needs_password_change' => false,
            'is_admin' => false
        ]);

        //Mail::to($user)->send(new NotificationMail());

        $roles = [];
        if($user->is_professor) {
            $roles[] = "professor";
        }else {
            $roles[] = "student";
        }

        if($user->is_admin) {
            $roles[] = "admin";
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        event(new Registered($user));

        return response()->json([
            'access_token' => $token,
            'token_type' => 'Bearer',
            'roles' => $roles,
        ]);
    }

    public function login(Request $request){
        if(!Auth::attempt($request->only('email', 'password'))){
            return response()->json([ 'message' => 'Invalid login' ], 401);
        }

        $user = User::where('email', $request['email'])->firstOrFail();

        $roles = [];
        if($user->is_professor) {
            $roles[] = "professor";
        }else {
            $roles[] = "student";
        }

        if($user->is_admin) {
            $roles[] = "admin";
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'access_token' => $token,
            'token_type' => 'Bearer',
            'roles' => $roles,
        ]);
    }

    public function changePassword(Request $request) {
        $validator = Validator::make($request->all(), [
            'password' => 'required|string|min:8'
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()], 400);
        }

        $validated = $validator->validated();

        Auth::user()->update([
            'password' => Hash::make($validated['password']),
            'needs_password_change' => false
        ]);
    }

}
