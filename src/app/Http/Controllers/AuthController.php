<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    function loginForm()
    {
        return view('auth.login');
    }

    function registerForm()
    {
        return view('auth.register');
    }

    function login(Request $r)
    {
        $c = $r->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        if (strtolower($c['username']) === 'admin') {
            $credentials = [
                'email' => 'admin@laundrygo.test',
                'password' => $c['password']
            ];
        } else {
            $credentials = [
                'name' => $c['username'],
                'password' => $c['password']
            ];
        }

        if (Auth::attempt($credentials)) {
            $r->session()->regenerate();
            return redirect('/');
        }

        return back()
            ->withErrors(['username' => 'Username atau password salah.'])
            ->onlyInput('username');
    }

    function register(Request $r)
    {
        $d = $r->validate([
            'name' => 'required|max:100|unique:users,name',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
            'no_ponsel' => 'required|max:20',
            'alamat' => 'required|max:255'
        ]);

        Auth::login(User::create($d + ['role' => 'pelanggan']));

        return redirect('/');
    }

    // Menampilkan halaman profile
    function profile()
    {
        return view('pelanggan.profile');
    }

    // Memperbarui informasi profile
    function updateProfile(Request $r)
    {
        $user = Auth::user();

        $d = $r->validate([
            'name' => 'required|max:100|unique:users,name,' . $user->id,
            'email' => 'required|email|unique:users,email,' . $user->id,
            'no_ponsel' => 'required|max:20',
            'alamat' => 'required|max:255'
        ]);

        $user->update($d);

        return back()->with('ok', 'Profil berhasil diperbarui.');
    }

    // Mengubah password
    function updatePassword(Request $r)
    {
        $r->validate([
            'password_lama' => 'required',
            'password_baru' => 'required|min:6|confirmed'
        ]);

        $user = Auth::user();

        if (!Hash::check($r->password_lama, $user->password)) {
            return back()->withErrors([
                'password_lama' => 'Password lama tidak sesuai.'
            ]);
        }

        $user->password = Hash::make($r->password_baru);
        $user->save();

        return back()->with('ok', 'Password berhasil diubah.');
    }

    function logout(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();

        return redirect('/login');
    }
}
