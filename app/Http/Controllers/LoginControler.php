<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;


class LoginControler extends Controller
{

    public function index()
    {
        return view("front.loginPage");
    }
    public function LoginSubmite(Request $request)
    {

        $data = $request->validate([
            "email" => ["email", "required"],
            "password" => ["required", "min:3", "max:30"],

        ], [

            "email.email" => "Password Or Email Is Not Correct",
            "email.required" => "Password Or Email Is Not Correct",
            "password.required" => "Password Or Email Is Not Correct",
            "password.min" => "Password Or Email Is Not Correct",
            "password.max" => "Password Or Email Is Not Correct",

        ]);
        if (!auth()->attempt($data)) {
            return back()->withErrors(["Wrong" => "Email Or Password is not Correct"]);
        }
        ;
        return redirect()->route("Products.index");
    }
    public function logout()
    {
        auth()->logout();
        return redirect()->route('auth.login');
    }
}