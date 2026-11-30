@extends('layouts.app')@section('content')
<div class="row g-3 mb-4">
@foreach([['💰','Pendapatan (lunas)','Rp'.number_format($pendapatan)],['📦','Total Pesanan',$pesanan->count()],['👥','Pelanggan',$pelanggan]] as $s)
<div class="col-md-4"><div class="card stat"><div class="card-body d-flex align-items-center gap-3"><div class="ic">{{ $s[0] }}</div><div><small class="text-muted">{{ $s[1] }}</small><h4>{{ $s[2] }}</h4></div></div></div></div>@endforeach</div>
<div class="card mb-4"><div class="card-body p-4"><h5 class="fw-bold mb-3">Pesanan Masuk</h5><div class="table-responsive"><table class="table align-middle"><tr class="small text-muted"><th>Kode</th><th>Pelanggan</th><th>Tanggal</th><th>Total</th><th>Status</th><th></th></tr>
@forelse($pesanan as $p)<tr><td class="fw-semibold">{{ $p->kode }}</td><td>{{ $p->user->name }}</td><td>{{ $p->tanggal }}</td><td>Rp{{ number_format($p->total) }}</td><td><span class="st st-{{ $p->status }}">{{ str_replace('_',' ',$p->status) }}</span></td><td><a class="btn btn-sm btn-outline-primary rounded-pill" href="/admin/pesanan/{{ $p->id }}">Kelola</a></td></tr>
@empty<tr><td colspan="6" class="text-center text-muted py-4">Belum ada pesanan.</td></tr>@endforelse</table></div></div></div>
<div class="row g-4"><div class="col-md-6"><div class="card h-100"><div class="card-body p-4"><h5 class="fw-bold mb-3">Layanan & Harga</h5>
@foreach($layanan as $l)<form method="post" action="/admin/layanan/{{ $l->id }}" class="d-flex justify-content-between align-items-center border-bottom py-1">@csrf @method('DELETE')<span>{{ $l->nama }} <b>Rp{{ number_format($l->tarif) }}/{{ $l->tipe=='kiloan'?'kg':'pcs' }}</b></span><button class="btn btn-sm text-danger">hapus</button></form>@endforeach
<form method="post" action="/admin/layanan" class="row g-2 mt-2">@csrf
<div class="col-12"><input name="nama" class="form-control" placeholder="Nama layanan" required></div>
<div class="col-4"><select name="tipe" class="form-select"><option>kiloan</option><option>satuan</option></select></div>
<div class="col-4"><input name="tarif" type="number" class="form-control" placeholder="Tarif" required></div>
<div class="col-4"><input name="estimasi_jam" type="number" class="form-control" value="24" required></div>
<div class="col-12"><button class="btn btn-primary btn-sm px-3">Tambah Layanan</button></div></form></div></div></div>
<div class="col-md-6"><div class="card h-100"><div class="card-body p-4"><h5 class="fw-bold mb-3">Mesin Cuci</h5>
@foreach($mesin as $m)<form method="post" action="/admin/mesin/{{ $m->id }}" class="d-flex gap-2 align-items-center border-bottom py-1">@csrf<span class="flex-grow-1">🫧 {{ $m->kode }} — {{ $m->nama }}</span>
<select name="status" class="form-select form-select-sm w-auto" onchange="this.form.submit()">@foreach(['tersedia','dipakai','rusak'] as $s)<option {{ $m->status==$s?'selected':'' }}>{{ $s }}</option>@endforeach</select></form>@endforeach
<form method="post" action="/admin/mesin" class="row g-2 mt-2">@csrf
<div class="col-4"><input name="kode" class="form-control" placeholder="Kode" required></div><div class="col-4"><input name="nama" class="form-control" placeholder="Nama" required></div><div class="col-4"><input name="tipe" class="form-control" placeholder="Tipe" required></div>
<div class="col-12"><button class="btn btn-primary btn-sm px-3">Tambah Mesin</button></div></form></div></div></div></div>@endsection
