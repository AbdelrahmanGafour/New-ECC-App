<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;


class RegisterController extends Controller
{
    public function Create(Request $request)
    {

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
        ]);


        User::create($data);
        return redirect()->route('auth.login')->with('success', 'Registration successful! Please log in.');

    }
    public function index()
    {
        return view("front.register");
    }
}