<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;
use App\Models\ApiKey;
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
        $apiKey = $request->header('X-API-KEY');

        // Validate API key and get user
        $user = ApiKey::where('key', $apiKey)->first()?->user;
        if (!$apiKey || !$user) {
            return response()->json(['error' => 'Invalid API key'], 401);
        }

        // Validate incoming request
        $request->validate([
            'name'    => 'required|string|max:255',
            'phone'   => 'required|string|max:20',
            'email'   => 'required|email|max:255',
            'message' => 'required|string',
        ]);

        // Save message linked to user
        $message = $user->messages()->create($request->all());

        // Send email notification safely
        try {
            Mail::to('maisharahman0101@gmail.com')->send(new MessageReceivedMail($message));
        } catch (\Exception $e) {
            \Log::error('Mail failed: '.$e->getMessage());
        }

        // Return JSON response
        return response()->json([
            'success' => true,
            'data'    => $message
        ], 201);
    }

    /**
     * Fetch all messages (API GET) for the API key user
     */
    public function index(Request $request)
    {
        $apiKey = $request->header('X-API-KEY');

        $user = ApiKey::where('key', $apiKey)->first()?->user;
        if (!$apiKey || !$user) {
            return response()->json(['error' => 'Invalid API key'], 401);
        }

        return response()->json($user->messages()->get());
    }

    /**
     * WebView to display messages in browser
     * This route is protected by auth middleware
     */
    public function view(Request $request)
    {
        $messages = $request->user()->messages()->get();
        return view('messages', compact('messages'));
    }
}
