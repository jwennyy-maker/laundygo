@extends('layouts.app')@section('content')
<div class="row text-center mb-4"><div class="col"><div class="card"><div class="card-body"><small>Pendapatan (lunas)</small><h4>Rp{{ number_format($pendapatan) }}</h4></div></div></div>
<div class="col"><div class="card"><div class="card-body"><small>Total Pesanan</small><h4>{{ $pesanan->count() }}</h4></div></div></div>
<div class="col"><div class="card"><div class="card-body"><small>Pelanggan</small><h4>{{ $pelanggan }}</h4></div></div></div></div>
<div class="card mb-4"><div class="card-body"><h5>Pesanan Masuk</h5><table class="table table-sm"><tr><th>Kode</th><th>Pelanggan</th><th>Tanggal</th><th>Total</th><th>Status</th><th></th></tr>
@foreach($pesanan as $p)<tr><td>{{ $p->kode }}</td><td>{{ $p->user->name }}</td><td>{{ $p->tanggal }}</td><td>Rp{{ number_format($p->total) }}</td><td>{{ $p->status }}</td><td><a href="/admin/pesanan/{{ $p->id }}">Kelola</a></td></tr>@endforeach</table></div></div>
<div class="row g-4"><div class="col-md-6"><div class="card"><div class="card-body"><h5>Layanan & Harga</h5>
@foreach($layanan as $l)<form method="post" action="/admin/layanan/{{ $l->id }}" class="d-flex justify-content-between">@csrf @method('DELETE')<span>{{ $l->nama }} — Rp{{ number_format($l->tarif) }}/{{ $l->tipe=='kiloan'?'kg':'pcs' }}</span><button class="btn btn-sm btn-link text-danger">hapus</button></form>@endforeach
<form method="post" action="/admin/layanan" class="row g-1 mt-2">@csrf
<div class="col-12"><input name="nama" class="form-control" placeholder="Nama layanan" required></div>
<div class="col-4"><select name="tipe" class="form-select"><option>kiloan</option><option>satuan</option></select></div>
<div class="col-4"><input name="tarif" type="number" class="form-control" placeholder="Tarif" required></div>
<div class="col-4"><input name="estimasi_jam" type="number" class="form-control" placeholder="Jam" value="24" required></div>
<div class="col-12"><button class="btn btn-primary btn-sm">Tambah Layanan</button></div></form></div></div></div>
<div class="col-md-6"><div class="card"><div class="card-body"><h5>Mesin Cuci</h5>
@foreach($mesin as $m)<form method="post" action="/admin/mesin/{{ $m->id }}" class="d-flex gap-2 mb-1">@csrf<span class="flex-grow-1">{{ $m->kode }} — {{ $m->nama }}</span>
<select name="status" class="form-select form-select-sm w-auto" onchange="this.form.submit()">@foreach(['tersedia','dipakai','rusak'] as $s)<option {{ $m->status==$s?'selected':'' }}>{{ $s }}</option>@endforeach</select></form>@endforeach
<form method="post" action="/admin/mesin" class="row g-1 mt-2">@csrf
<div class="col-4"><input name="kode" class="form-control" placeholder="Kode" required></div><div class="col-4"><input name="nama" class="form-control" placeholder="Nama" required></div><div class="col-4"><input name="tipe" class="form-control" placeholder="Tipe" required></div>
<div class="col-12"><button class="btn btn-primary btn-sm">Tambah Mesin</button></div></form></div></div></div></div>@endsection
