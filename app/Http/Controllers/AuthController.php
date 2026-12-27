<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register_page()
    {

        return view("auth.register");
    }
    public function login_page()
    {
        return view("auth.login");
    }
    public function register_action(RegisterRequest $request)
    {

        $data = $request->validated();

        // $password_hash = Hash::make($data["password"]);

        $user = User::create($data);
        // dd("here");

        Auth::login($user);

        $request->session()->regenerateToken();

        return redirect("/products");
    }
    public function login_action(LoginRequest $request)
    {

        if (Auth::attempt($request->validated())) {
            $request->session()->regenerateToken();
            return redirect("/products")->with("success", "user logged in successfully");

        } else {
            return back()->withErrors(["email" => "incorrect email or password"]);
        }
    }
    
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();

        return redirect("/auth/login");
    }
}
