<?php


namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        return view('front.contact');
    }

    public function sendMessage(Request $request)
    {

        $data = $request->validate([
            "Name" => ["required", 'min:3', 'max:10'],
            "Email" => ["required", "Email"],
            "Message" => ["required", "min:10", 'max:500'],
        ], [

            "Name.required" => "This Field Is Required",
            "Name.min" => "Your Name Must Be MoreThan 3 Char",
            "Name.max" => "Your Name Must Be LessThan 3 Char",
            "Email.required" => "This Email Is Required",
            "Email.Email" => "This Email Is Invalid or Not Correct",
            "Message.required" => "Message Field Is Required",
            "Message.min" => "Your Message Must Be MoreThan 3 Char",
            "Message.max" => "Your Message Must Be LessThan 3 Char",

        ]);

        $Message = new Message();
        $Message->name = $data['Name'];
        $Message->email = $data['Email'];
        $Message->message = $data['Message'];
        $Message->save();
        return back()->with('success', 'Data Inserted successfully');


    }
}