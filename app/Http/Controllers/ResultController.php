<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Result;

class ResultController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'mode' => 'required|in:practice,game',
            'wpm' => 'required|integer|min:0|max:400',
            'accuracy' => 'required|integer|min:0|max:100',
            'errors' => 'nullable|integer|min:0|max:10000',
            'duration_sec' => 'nullable|integer|min:0|max:100000',
            'meta' => 'nullable|string|max:2000',
        ]);

        $data['user_id'] = Auth::id();
        $data['errors'] = $data['errors'] ?? 0;
        $data['duration_sec'] = $data['duration_sec'] ?? 0;

        Result::create($data);

        return response()->json(['ok' => true]);
    }
}
