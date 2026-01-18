<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;

class MessageController extends Controller
{
    // Store a new message (API POST)
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'message' => 'required|string',
        ]);

        $message = Message::create($request->all());

        return response()->json([
            'success' => true,
            'data' => $message
        ], 201);
    }

    // Fetch all messages (API GET)
    public function index()
    {
        $messages = Message::all();
        return response()->json($messages);
    }

    // WebView to display messages in browser
    public function view()
    {
        $messages = Message::all();
        return view('messages', compact('messages'));
    }
}
