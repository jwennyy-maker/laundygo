@extends('layouts.app')@section('content')
<div class="card mx-auto" style="max-width:480px"><div class="card-body"><h4>Registrasi Pelanggan</h4>
<form method="post" action="/register">@csrf
@foreach(['name'=>'Nama','email'=>'Email','no_ponsel'=>'No. Ponsel','alamat'=>'Alamat'] as $k=>$l)
<input name="{{ $k }}" class="form-control mb-2" placeholder="{{ $l }}" value="{{ old($k) }}" required>@endforeach
<input name="password" type="password" class="form-control mb-2" placeholder="Password (min 6)" required>
<input name="password_confirmation" type="password" class="form-control mb-3" placeholder="Ulangi password" required>
<button class="btn btn-primary w-100">Daftar</button></form></div></div>@endsection
