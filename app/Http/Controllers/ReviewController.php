<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;

class ReviewController extends Controller
{
    public function index()
    {
        // Корневые отзывы (parent_id = null), подгружаем ответы
        $reviews = Review::whereNull('parent_id')
            ->with(['replies.replies']) // 2 уровня достаточно для начала
            ->latest()
            ->get();

        return view('reviews', compact('reviews'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'parent_id' => ['nullable','integer','exists:reviews,id'],
            'name'      => ['nullable','string','max:80'],
            'text'      => ['required','string','max:800'],
        ]);

        Review::create([
            'user_id'   => auth()->id(),
            'parent_id' => $data['parent_id'] ?? null,
            'name'      => $data['name'] ?: (auth()->user()->name ?? null),
            'text'      => $data['text'],
        ]);

        return back()->with('success', 'Отправлено ✅');
    }
}
