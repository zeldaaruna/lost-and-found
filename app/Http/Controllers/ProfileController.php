<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function show(Request $request): View
    {
        $user = $request->user();
        $isAdmin = $user->role === 'admin';

        return view('profile.show', [
            'user' => $user,
            'isAdmin' => $isAdmin,
            'layout' => $isAdmin ? 'layouts.admin' : 'layouts.student',
            'passwordRoute' => $isAdmin
                ? route('admin.profile.password')
                : route('student.profile.password'),
        ]);
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('status_message', 'Kata sandi berhasil diperbarui.');
    }
}
