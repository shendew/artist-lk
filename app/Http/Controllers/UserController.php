<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class UserController extends Controller
{
    public function showLogin(){
        return view('auth.login');
    }

    public function showRegister(){
        return view('auth.register');
    }

    public function login(Request $request){
        // Handle login logic here
        $validated=$request->validate([
            'email'=>'required|email|exists:users,email',
            'password'=> 'required|string'
        ]);

        if(Auth::attempt($validated)){
            $request->session()->regenerate();
            return redirect()->route('dashboard');
        }
        
        throw ValidattionException::withMessages([
            'email'=>'The provided credentials do not match our records.'
        ]);
    }

    public function register(Request $request){
        // Handle registration logic here
        $validated=$request->validate([
            'name'=>'required|string|max:255',
            'email'=>'required|email|unique:users',
            'password'=>'required|string|min:8|confirmed'
        ]);

        $user=User::create($validated);

        Auth::login($user);
        return redirect()->route('dasboard');
    }

    public function logout(Request $request){
        Auth::logout();
        $request->sessions()->invalidate();
        $request->sessions()->regenerateToken();
        return redirect()->route('welcome');
    }
}
