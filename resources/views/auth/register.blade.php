@extends('layouts.app')@section('content')
<div class="card mx-auto overflow-hidden" style="max-width:860px"><div class="row g-0">
<div class="col-md-5 side p-4 d-flex flex-column justify-content-center"><div style="font-size:3rem">✨</div><h3 class="fw-bold">Gabung LaundryGo</h3>
<p class="opacity-75">Buat akun pelanggan dan mulai pesan laundry dalam hitungan detik.</p></div>
<div class="col-md-7 p-4 p-md-5"><h4 class="fw-bold mb-4">Registrasi Pelanggan</h4>
<form method="post" action="/register">@csrf
@foreach(['name'=>'Nama lengkap','email'=>'Email','no_ponsel'=>'No. ponsel','alamat'=>'Alamat'] as $k=>$l)
<input name="{{ $k }}" class="form-control mb-2" placeholder="{{ $l }}" value="{{ old($k) }}" required>@endforeach
<div class="row g-2 mb-3"><div class="col"><input name="password" type="password" class="form-control" placeholder="Password (min 6)" required></div>
<div class="col"><input name="password_confirmation" type="password" class="form-control" placeholder="Ulangi password" required></div></div>
<button class="btn btn-primary w-100 py-2">Daftar</button></form>
<p class="mt-3 mb-0 small text-center">Sudah punya akun? <a href="/login">Masuk</a></p></div></div></div>@endsection
