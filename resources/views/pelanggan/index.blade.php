@extends('layouts.app')@section('content')
<div class="hero p-4 mb-4"><h4 class="fw-bold mb-1">Halo, {{ auth()->user()->name }} 👋</h4><div class="opacity-75">Pilih mesin yang tersedia dan buat pesanan laundry-mu.</div></div>
<h6 class="fw-semibold mb-2">Status Mesin</h6>
<div class="row g-3 mb-4">@foreach($mesin as $m)<div class="col-6 col-md-3"><div class="card mesin"><div class="ic">🫧</div><div class="fw-semibold">{{ $m->nama }}</div><small class="text-muted d-block mb-2">{{ $m->tipe }}</small><span class="st st-{{ $m->status }} mx-auto">{{ $m->status }}</span></div></div>@endforeach</div>
<div class="row g-4"><div class="col-lg-5"><div class="card"><div class="card-body p-4"><h5 class="fw-bold mb-3">Buat Pesanan</h5>
<form method="post" action="/pelanggan/pesanan">@csrf
<label class="small text-muted">Layanan</label><select name="layanan_id" class="form-select mb-2" required>@foreach($layanan as $l)<option value="{{ $l->id }}">{{ $l->nama }} — Rp{{ number_format($l->tarif) }}/{{ $l->tipe=='kiloan'?'kg':'pcs' }}</option>@endforeach</select>
<label class="small text-muted">Mesin</label><select name="mesin_id" class="form-select mb-2" required>@foreach($mesin->where('status','tersedia') as $m)<option value="{{ $m->id }}">{{ $m->nama }} ({{ $m->tipe }})</option>@endforeach</select>
<label class="small text-muted">Estimasi berat (kg) / jumlah (pcs)</label><input name="qty" type="number" step="0.1" class="form-control mb-2" required>
<input name="catatan" class="form-control mb-3" placeholder="Catatan (opsional)">
<button class="btn btn-primary w-100">Kirim Pesanan</button></form></div></div>
<div class="card mt-3"><div class="card-body p-4"><h6 class="fw-bold">Daftar Layanan</h6>@foreach($layanan as $l)<div class="d-flex justify-content-between small py-1"><span>{{ $l->nama }}</span><b>Rp{{ number_format($l->tarif) }}/{{ $l->tipe=='kiloan'?'kg':'pcs' }}</b></div>@endforeach</div></div></div>
<div class="col-lg-7"><div class="card"><div class="card-body p-4"><h5 class="fw-bold mb-3">Riwayat Pesanan</h5>
<div class="table-responsive"><table class="table align-middle"><tr class="small text-muted"><th>Kode</th><th>Tanggal</th><th>Total</th><th>Status</th><th></th></tr>
@forelse($pesanan as $p)<tr><td class="fw-semibold">{{ $p->kode }}</td><td>{{ $p->tanggal }}</td><td>Rp{{ number_format($p->total) }}</td><td><span class="st st-{{ $p->status }}">{{ str_replace('_',' ',$p->status) }}</span></td><td><a href="/pelanggan/pesanan/{{ $p->id }}">Detail</a></td></tr>
@empty<tr><td colspan="5" class="text-center text-muted py-4">Belum ada pesanan.</td></tr>@endforelse</table></div></div></div></div></div>@endsection
