<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;


class ProfileController extends Controller
{
    public function show(Request $request)
    {
        return view('profile', [
            'user' => $request->user(),
        ]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => ['required','string','max:255'],
            'email' => [
                'required','email','max:255',
                Rule::unique('users','email')->ignore($user->id)
            ],
            'gender' => ['nullable', Rule::in(['female','male','other'])],
            'birth_date' => ['nullable','date'],
            'country' => ['nullable','string','max:120'],
            'city' => ['nullable','string','max:120'],
            'bio' => ['nullable','string','max:1000'],
        ]);

        $user->fill($data);
        $user->save();

        return back()->with('profile_saved', true);
    }

    public function updatePassword(Request $request)
    {
        $user = $request->user();

        // если вход через Google — не меняем пароль (по желанию можно разрешить позже)
        if ($user->provider === 'google') {
            return back();
        }

        $request->validate([
            'current_password' => ['required','string'],
            'password' => ['required','string','min:6','confirmed'],
        ]);

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors([
                'current_password' => 'Текущий пароль введён неверно.',
            ]);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        return back()->with('password_saved', true);
    }
}
