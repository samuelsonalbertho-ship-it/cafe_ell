<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Pelanggan;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name'     => ['required', 'string', 'min:5', 'max:255', 'regex:/^[\pL\s]+$/u'],
            'email'    => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', \Illuminate\Validation\Rules\Password::defaults()],
            'no_hp'    => ['nullable', 'string', 'max:20'],
            'alamat'   => ['nullable', 'string', 'max:255'],
        ], [
            'name.required'     => 'Nama wajib diisi.',
            'name.min'         => 'Nama minimal 5 karakter.',
            'name.regex'       => 'Nama hanya boleh berisi huruf dan spasi.',
            'email.required'    => 'Email wajib diisi.',
            'email.unique'      => 'Email sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.confirmed'=> 'Konfirmasi password tidak cocok.',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'pelanggan',
        ]);

        // Simpan data pelanggan tambahan
        Pelanggan::create([
            'user_id' => $user->id,
            'no_hp'   => $request->no_hp,
            'alamat'  => $request->alamat,
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect()->route('pelanggan.dashboard')->with('success', 'Selamat datang di Brewora! 🎉');
    }
}