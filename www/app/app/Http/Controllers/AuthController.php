<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()    { return view('auth.login'); }
    public function showRegister() { return view('auth.register'); }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return match (Auth::user()->role) {
                'admin'    => redirect()->route('admin.verifikasi.index'),
                'psikolog' => redirect()->route('psikolog.jadwal'),
                default    => redirect()->route('pasien.booking.create'),
            };
        }

        return back()->withErrors(['email' => 'Email atau kata sandi salah.'])->onlyInput('email');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|unique:users,email',
            'birth_date' => 'required|date|before:today',
            'phone'      => 'required|string|max:20',
            'password'   => 'required|min:6|confirmed',
        ]);

        $user = User::create([
            'name'       => $data['name'],
            'email'      => $data['email'],
            'birth_date' => $data['birth_date'],
            'phone'      => $data['phone'],
            'role'       => 'pasien',
            'password'   => Hash::make($data['password']),
        ]);

        Auth::login($user);
        return redirect()->route('pasien.booking.create');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}