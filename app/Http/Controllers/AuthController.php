<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function formLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate(
            [
                'username' => 'required|string',
                'password' => 'required|string',
            ],
            [
                'required' => ':attribute wajib diisi.',
            ],
            [
                'username' => 'Username',
                'password' => 'Kata sandi',
            ]
        );

        if (Auth::attempt($data)) {
            $request->session()->regenerate();

            $tujuan = Auth::user()->isAdmin() ? '/admin' : '/';

            return redirect()->intended($tujuan);
        }

        return back()
            ->withErrors(['username' => 'Username atau kata sandi salah.'])
            ->onlyInput('username');
    }

    public function formRegistrasi()
    {
        return view('auth.register');
    }

    public function registrasi(Request $request)
    {
        $data = $request->validate(
            [
                'nama_lengkap' => 'required|string|max:100',
                'username' => 'required|string|alpha_dash|max:50|unique:pengguna,username',
                'email' => 'required|email|max:100|unique:pengguna,email',
                'no_whatsapp' => ['required', 'regex:/^(08|628)[0-9]{8,12}$/'],
                'alamat' => 'nullable|string|max:500',
                'password' => 'required|string|min:8',
            ],
            [
                'required' => ':attribute wajib diisi.',
                'unique' => ':attribute sudah digunakan.',
                'email' => 'Format email tidak valid.',
                'regex' => 'Format nomor WhatsApp tidak valid.',
                'min' => ':attribute minimal :min karakter.',
                'max' => ':attribute maksimal :max karakter.',
                'confirmed' => 'Konfirmasi kata sandi tidak cocok.',
                'alpha_dash' => ':attribute hanya boleh huruf, angka, strip, dan garis bawah.',
            ],
            [
                'nama_lengkap' => 'Nama lengkap',
                'username' => 'Username',
                'email' => 'Email',
                'no_whatsapp' => 'Nomor WhatsApp',
                'alamat' => 'Alamat',
                'password' => 'Kata sandi',
            ]
        );

        $nomor = $data['no_whatsapp'];
        if (str_starts_with($nomor, '08')) {
            $nomor = '62' . substr($nomor, 1);
        }

        $pengguna = Pengguna::create([
            'nama_lengkap' => $data['nama_lengkap'],
            'username' => $data['username'],
            'email' => $data['email'],
            'no_whatsapp' => $nomor,
            'alamat' => $data['alamat'] ?? null,
            'password' => $data['password'],
            'peran' => 'Pelanggan',
        ]);

        Auth::login($pengguna);
        $request->session()->regenerate();

        return redirect('/');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}