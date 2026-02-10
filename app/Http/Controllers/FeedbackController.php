<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Feedback;

class FeedbackController extends Controller
{
    public function page()
    {
        $items = Feedback::latest()->get();

        return view('feedback', [
            'items' => $items,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'    => ['required','string','max:120'],
            'email'   => ['nullable','email','max:190'],
            'message' => ['required','string','max:2000'],
        ]);

        Feedback::create([
            'user_id' => auth()->id(),
            'name' => $data['name'],
            'email' => $data['email'] ?? null,
            'message' => $data['message'],
        ]);

        return back()->with('feedback_sent', true);
    }
}
