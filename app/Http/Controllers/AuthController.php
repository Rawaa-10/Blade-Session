<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegistrationRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function register(RegistrationRequest $request){
        $user = User::create([
            'name'=> $request['name'],
            'last_name'=> $request['last_name'],
            'email'=> $request['email'],
            'password'=> Hash::make($request['password']),
        ]);

        $token = $user->createToken('api token')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token'=> $token
        ]);
    }
    public function login(Request $request){
        $validated = $request->validate([
            'email' => ['required'],
            'password' => ['required']  
        ]);
        Auth::attempt([
            'email' => $validated['email'],
            'password' => $validated['password']
        ]);
        // $request->session()->regenerate();
        // return redirect()->intended(route('posts'));
        $user = auth()->user();

        $token = $user->createToken('wkso')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token'=> $token
        ]);
    }

    public function me(){
        return auth()->user();
    }

    public function logout(Request $request){
        $request->user->currentAccessToken()->delete();
        return response()->json([
            'message'=> 'Logged out successfully'
        ]);
    }

    public function loginView(Request $request){
        return view('auth.login');
    }

    public function registerView(Request $request){
        return view('auth.register');
    }

}
