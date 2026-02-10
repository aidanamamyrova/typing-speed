<?php

namespace App\Http\Controllers;

class TypingController extends Controller
{
    public function index()
    {
        $text = "Скоропечатание развивает концентрацию и точность набора текста.";
        return view('typing.index', compact('text'));
    }
}
