<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
class AuthController extends Controller {
  function loginForm() { return view('auth.login'); }
  function registerForm() { return view('auth.register'); }
  function login(Request $r) {
    $c = $r->validate(['email' => 'required|email', 'password' => 'required']);
    if (Auth::attempt($c)) { $r->session()->regenerate(); return redirect('/'); }
    return back()->withErrors('Email atau password salah.')->onlyInput('email');
  }
  function register(Request $r) {
    $d = $r->validate(['name' => 'required|max:100', 'email' => 'required|email|unique:users', 'password' => 'required|min:6|confirmed', 'no_ponsel' => 'required|max:20', 'alamat' => 'required|max:255']);
    Auth::login(User::create($d + ['role' => 'pelanggan']));
    return redirect('/');
  }
  function logout(Request $r) { Auth::logout(); $r->session()->invalidate(); $r->session()->regenerateToken(); return redirect('/login'); }
}
