
@extends('layouts.app')

@section('content')

<div class="mb-4">
    <a href="/pelanggan" class="text-decoration-none">
        &larr; Kembali ke Dashboard
    </a>
    <h4 class="fw-bold mt-3">Profile Saya</h4>
    <p class="text-muted">Kelola informasi akun LaundryGo kamu.</p>
</div>

<div class="row g-4">

    <!-- Informasi Profil -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-body p-4">

                <div class="text-center mb-4">
                    <div class="rounded-circle bg-primary-subtle text-primary d-inline-flex align-items-center justify-content-center"
                         style="width:80px;height:80px;font-size:35px;">
                        👤
                    </div>
                    <h5 class="fw-bold mt-3 mb-1">
                        {{ auth()->user()->name }}
                    </h5>
                    <small class="text-muted">Pelanggan LaundryGo</small>
                </div>

                <h5 class="fw-bold mb-3">Informasi Pribadi</h5>

                <form method="POST" action="/pelanggan/profile">
                    @csrf
                    @method('PUT')

                    <label class="small text-muted mb-1">Nama Lengkap</label>
                    <input type="text" name="name"
                           class="form-control mb-3"
                           value="{{ old('name', auth()->user()->name) }}"
                           required>

                    <label class="small text-muted mb-1">Email</label>
                    <input type="email" name="email"
                           class="form-control mb-3"
                           value="{{ old('email', auth()->user()->email) }}"
                           required>

                    <label class="small text-muted mb-1">Nomor HP</label>
                    <input type="text" name="no_ponsel"
                           class="form-control mb-3"
                           value="{{ old('no_ponsel', auth()->user()->no_ponsel) }}"
                           required>

                    <label class="small text-muted mb-1">Alamat</label>
                    <textarea name="alamat" class="form-control mb-3"
                              rows="3" required>{{ old('alamat', auth()->user()->alamat) }}</textarea>

                    <button type="submit" class="btn btn-primary w-100">
                        Simpan Perubahan Profil
                    </button>
                </form>

            </div>
        </div>
    </div>

    <!-- Ubah Password -->
    <div class="col-lg-6">
        <div class="card mb-4">
            <div class="card-body p-4">

                <h5 class="fw-bold mb-2">🔒 Ubah Password</h5>
                <p class="text-muted small mb-4">
                    Gunakan password lama untuk membuat password baru.
                </p>

                <form method="POST" action="/pelanggan/profile/password">
                    @csrf
                    @method('PUT')

                    <label class="small text-muted mb-1">Password Lama</label>
                    <input type="password" name="password_lama"
                           class="form-control mb-3" required>

                    <label class="small text-muted mb-1">Password Baru</label>
                    <input type="password" name="password_baru"
                           class="form-control mb-3"
                           minlength="6" required>

                    <label class="small text-muted mb-1">Konfirmasi Password Baru</label>
                    <input type="password"
                           name="password_baru_confirmation"
                           class="form-control mb-3"
                           minlength="6" required>

                    <button type="submit" class="btn btn-primary w-100">
                        Ubah Password
                    </button>
                </form>

            </div>
        </div>

        <!-- Logout -->
        <div class="card">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-2">Keluar dari Akun</h5>
                <p class="text-muted small">
                    Akhiri sesi penggunaan akun LaundryGo kamu.
                </p>

                <form method="POST" action="/logout">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger w-100">
                        Logout
                    </button>
                </form>
            </div>
        </div>

    </div>
</div>

@endsection
