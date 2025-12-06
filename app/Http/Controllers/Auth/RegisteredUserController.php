<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
   public function store(Request $request)
{
    $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
        'password' => ['required', 'confirmed', Rules\Password::defaults()],
        'nik' => ['required', 'string', 'size:16', 'unique:users', 'regex:/^[0-9]{16}$/'],
        'alamat' => ['required', 'string', 'max:255'],
        'no_telepon' => ['required', 'string', 'max:15', 'regex:/^[0-9+\-\s]{10,15}$/'],
    ], [
        'nik.size' => 'NIK harus 16 digit',
        'nik.regex' => 'NIK hanya boleh berisi angka',
        'no_telepon.regex' => 'Format nomor telepon tidak valid',
    ]);

    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role' => 'warga', // Default role warga
        'nik' => $request->nik,
        'alamat' => $request->alamat,
        'no_telepon' => $request->no_telepon,
    ]);

    event(new Registered($user));

    Auth::login($user);

    return redirect(route('dashboard', absolute: false));
    }
}
