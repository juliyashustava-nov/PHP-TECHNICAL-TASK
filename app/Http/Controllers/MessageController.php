<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;   
use App\Models\Message;

class MessageController extends Controller
{
    public function index()
    {
        $messages = Message::latest()->get();
        return view('messages', compact('messages'));
    }

    public function store(Request $request)
    {
      
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string|max:1000',
        ]);

       
        Message::create($request->all());

     
        return redirect()->back()->with('success', 'Message sent successfully!');
    }
}