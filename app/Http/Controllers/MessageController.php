<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;
use App\Mail\MessageReceivedMail;
use Illuminate\Support\Facades\Mail;

class MessageController extends Controller
{
    /**
     * Apply auth middleware only to WebView
     */
    public function __construct()
    {
        $this->middleware('auth')->only('view'); // Protect only the web view
    }

    /**
     * Store a new message (API POST)
     */
    public function store(Request $request)
    {
        // Validate incoming request
        $request->validate([
            'name'    => 'required|string|max:255',
            'phone'   => 'required|string|max:20',
            'email'   => 'required|email|max:255',
            'message' => 'required|string',
        ]);

        // Save message to database
        $message = Message::create($request->all());

        // Send email notification
        Mail::to('maisharahman0101@gmail.com')->send(new MessageReceivedMail($message));

        // Return JSON response
        return response()->json([
            'success' => true,
            'data'    => $message
        ], 201);
    }

    /**
     * Fetch all messages (API GET)
     */
    public function index()
    {
        return response()->json(Message::all());
    }

    /**
     * WebView to display messages in browser
     * This route is protected by auth middleware
     */
    public function view()
    {
        $messages = Message::all();
        return view('messages', compact('messages'));
    }
}
