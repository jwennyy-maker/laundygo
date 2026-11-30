@extends('layouts.app')@section('content')
<a href="/admin">&larr; Kembali</a><div class="card mt-2"><div class="card-body">
<h5>{{ $p->kode }} — {{ $p->user->name }} ({{ $p->user->no_ponsel }}) <span class="badge bg-info">{{ $p->status }}</span></h5>
<p>{{ $p->detail->layanan->nama }} | {{ $p->detail->mesin?->nama }} | Estimasi: {{ $p->detail->qty }} | Aktual: {{ $p->detail->qty_aktual ?? '-' }} | <b>Total Rp{{ number_format($p->total) }}</b><br>Catatan: {{ $p->catatan ?? '-' }}</p>
<form method="post" action="/admin/pesanan/{{ $p->id }}/qty" class="d-flex gap-2 mb-3">@csrf<input name="qty_aktual" type="number" step="0.1" class="form-control w-auto" placeholder="Berat/jumlah aktual" required><button class="btn btn-secondary">Simpan & Hitung</button></form>
<form method="post" action="/admin/pesanan/{{ $p->id }}/status" class="d-flex gap-2 mb-3">@csrf
<select name="status" class="form-select w-auto">@foreach(['diterima','ditolak','diproses','selesai','diambil'] as $s)<option>{{ $s }}</option>@endforeach</select><button class="btn btn-primary">Ubah Status</button></form>
<h6>Pembayaran</h6>@forelse($p->pembayaran as $b)
<form method="post" action="/admin/pembayaran/{{ $b->id }}" class="d-flex gap-2 align-items-center mb-1">@csrf<a href="{{ asset('storage/'.$b->bukti) }}" target="_blank">Bukti #{{ $b->id }}</a><b>{{ $b->status }}</b>
<button name="status" value="lunas" class="btn btn-sm btn-success">Lunas</button><button name="status" value="ditolak" class="btn btn-sm btn-danger">Tolak</button></form>
@empty<small class="text-muted">Belum ada bukti bayar.</small>@endforelse</div></div>@endsection
