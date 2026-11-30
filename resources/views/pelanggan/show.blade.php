@extends('layouts.app')@section('content')
<a href="/pelanggan">&larr; Kembali</a><div class="card mt-2"><div class="card-body">
<h5>Pesanan {{ $p->kode }} <span class="badge bg-info">{{ $p->status }}</span></h5>
<p>Layanan: {{ $p->detail->layanan->nama }} | Mesin: {{ $p->detail->mesin?->nama }}<br>
Estimasi: {{ $p->detail->qty }} | Aktual: {{ $p->detail->qty_aktual ?? '-' }}<br><b>Total: Rp{{ number_format($p->total) }}</b></p>
<h6>Pembayaran (QRIS)</h6>
@foreach($p->pembayaran as $b)<div>Bukti #{{ $b->id }} — <b>{{ $b->status }}</b> <a href="{{ asset('storage/'.$b->bukti) }}" target="_blank">lihat</a></div>@endforeach
@if(in_array($p->status,['diterima','diproses','selesai']) && !$p->lunas())
<form method="post" action="/pelanggan/pesanan/{{ $p->id }}/bayar" enctype="multipart/form-data" class="mt-2">@csrf
<input type="file" name="bukti" accept="image/*" class="form-control mb-2" required><button class="btn btn-success">Unggah Bukti Bayar</button></form>@endif
</div></div>@endsection
