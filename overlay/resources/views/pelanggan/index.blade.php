@extends('layouts.app')@section('content')
<div class="row g-4"><div class="col-md-5"><div class="card mb-3"><div class="card-body"><h5>Buat Pesanan (Self Service)</h5>
<form method="post" action="/pelanggan/pesanan">@csrf
<select name="layanan_id" class="form-select mb-2" required>@foreach($layanan as $l)<option value="{{ $l->id }}">{{ $l->nama }} — Rp{{ number_format($l->tarif) }}/{{ $l->tipe=='kiloan'?'kg':'pcs' }}</option>@endforeach</select>
<select name="mesin_id" class="form-select mb-2" required>@foreach($mesin->where('status','tersedia') as $m)<option value="{{ $m->id }}">{{ $m->nama }} ({{ $m->tipe }})</option>@endforeach</select>
<input name="qty" type="number" step="0.1" class="form-control mb-2" placeholder="Estimasi berat (kg) / jumlah (pcs)" required>
<input name="catatan" class="form-control mb-2" placeholder="Catatan (opsional)">
<button class="btn btn-primary">Kirim Pesanan</button></form></div></div>
<div class="card"><div class="card-body"><h5>Status Mesin</h5>@foreach($mesin as $m)<div class="d-flex justify-content-between"><span>{{ $m->nama }}</span><span class="badge bg-{{ ['tersedia'=>'success','dipakai'=>'warning','rusak'=>'danger'][$m->status] }}">{{ $m->status }}</span></div>@endforeach</div></div></div>
<div class="col-md-7"><div class="card"><div class="card-body"><h5>Riwayat Pesanan</h5><table class="table table-sm">
<tr><th>Kode</th><th>Tanggal</th><th>Total</th><th>Status</th><th></th></tr>
@foreach($pesanan as $p)<tr><td>{{ $p->kode }}</td><td>{{ $p->tanggal }}</td><td>Rp{{ number_format($p->total) }}</td><td>{{ $p->status }}</td><td><a href="/pelanggan/pesanan/{{ $p->id }}">Detail</a></td></tr>@endforeach
</table></div></div>
<div class="card mt-3"><div class="card-body"><h5>Daftar Layanan</h5>@foreach($layanan as $l)<div>{{ $l->nama }} — Rp{{ number_format($l->tarif) }}/{{ $l->tipe=='kiloan'?'kg':'pcs' }} (±{{ $l->estimasi_jam }} jam)</div>@endforeach</div></div></div></div>@endsection
