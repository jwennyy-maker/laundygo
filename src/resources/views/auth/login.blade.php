@extends('layouts.app')

@section('content')
<div class="card mx-auto overflow-hidden" style="max-width:860px">
    <div class="row g-0">
        <div class="col-md-5 side p-4 d-flex flex-column justify-content-center">
            <div style="font-size:3rem">🧺</div>
            <h3 class="fw-bold">LaundryGo</h3>
            <p class="opacity-75">Laundry self service, tinggal pilih mesin dan pantau status cucianmu dari mana saja.</p>
            <div class="small">
                ✔ Pesan online<br>
                ✔ Pantau status mesin<br>
                ✔ Bayar via QRIS
            </div>
        </div>

        <div class="col-md-7 p-4 p-md-5">
            <h4 class="fw-bold mb-1">Selamat datang 👋</h4>
            <p class="text-muted small mb-4">Masuk untuk melanjutkan</p>

            <form method="POST" action="/login">
                @csrf

                <label class="small text-muted">Username</label>
                <input name="username" type="text"
                    class="form-control mb-3"
                    value="{{ old('username') }}"
                    placeholder="Masukkan username" required>

                <label class="small text-muted">Password</label>
                <input name="password" type="password"
                    class="form-control mb-4"
                    placeholder="Masukkan password" required>

                <button class="btn btn-primary w-100 py-2">Masuk</button>
            </form>

            <p class="mt-4 mb-0 small text-center">
                Belum punya akun? <a href="/register">Daftar sekarang</a>
            </p>
        </div>
    </div>
</div>
@endsection
