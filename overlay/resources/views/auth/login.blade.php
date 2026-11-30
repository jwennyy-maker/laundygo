@extends('layouts.app')@section('content')
<div class="card mx-auto" style="max-width:420px"><div class="card-body"><h4>Login</h4>
<form method="post" action="/login">@csrf
<input name="email" type="email" class="form-control mb-2" placeholder="Email" value="{{ old('email') }}" required>
<input name="password" type="password" class="form-control mb-3" placeholder="Password" required>
<button class="btn btn-primary w-100">Masuk</button></form>
<p class="mt-3 mb-0 small">Belum punya akun? <a href="/register">Daftar</a></p></div></div>@endsection
