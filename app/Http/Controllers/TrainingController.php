<?php

namespace App\Http\Controllers;

use App\Models\Result;

class TrainingController extends Controller
{
    public function dashboard()
    {
        // Гость -> демо-страница (без данных из БД)
        if (!auth()->check()) {
            return view('training.dashboard', [
                'isGuest' => true,
                'stats' => null,
                'recent' => collect(),
            ]);
        }

        $userId = auth()->id();

        $recent = Result::where('user_id', $userId)
            ->latest()
            ->take(20)
            ->get();

        $bestWpm = Result::where('user_id', $userId)->max('wpm');
        $avgWpm = (int) round(Result::where('user_id', $userId)->avg('wpm'));
        $avgAcc = (int) round(Result::where('user_id', $userId)->avg('accuracy'));
        $total = Result::where('user_id', $userId)->count();

        return view('training.dashboard', [
            'isGuest' => false,
            'stats' => [
                'best_wpm' => $bestWpm ?? 0,
                'avg_wpm' => $avgWpm ?? 0,
                'avg_acc' => $avgAcc ?? 0,
                'total' => $total ?? 0,
            ],
            'recent' => $recent,
        ]);
    }
}
