<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\ApiKey;

class ApiKeyController extends Controller
{
    public function store(Request $request)
    {
        $apiKey = ApiKey::create([
            'user_id' => auth()->id(),
            'key' => Str::random(40),
            'name' => $request->name ?? 'Default Key',
        ]);

        return response()->json([
            'api_key' => $apiKey->key
        ]);
    }
}
