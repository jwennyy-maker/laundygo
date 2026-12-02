
@extends('layouts.app')

@section('content')
<a href="/pelanggan">&larr; Kembali</a>

<div class="card mt-3">
    <div class="card-body p-4">

        <h5>
            Pesanan {{ $p->kode }}
            <span class="badge bg-info">{{ $p->status }}</span>
        </h5>

        <p>
            Layanan: {{ $p->detail->layanan->nama }} |
            Mesin: {{ $p->detail->mesin?->nama }}
            <br>
            Estimasi: {{ $p->detail->qty }} |
            Aktual: {{ $p->detail->qty_aktual ?? '-' }}
            <br>
            <b>Total: Rp{{ number_format($p->total) }}</b>
        </p>

        <hr>

        <h5 class="fw-bold mb-3">Pembayaran QRIS</h5>

        @if(!$p->lunas())
            <div class="text-center p-3 mb-3 rounded"
                 style="background:#f0f7ff">

                <p class="fw-semibold mb-2">
                    Scan QRIS untuk melakukan pembayaran
                </p>

                <img
                    src="{{ asset('images/qris.jpeg') }}"
                    alt="QRIS LaundryGo"
                    class="img-fluid rounded"
                    style="max-width:350px; width:100%;"
                >

                <p class="text-muted mt-2 mb-0">
                    Total pembayaran:
                </p>

                <h4 class="fw-bold text-primary">
                    Rp{{ number_format($p->total) }}
                </h4>
            </div>
        @else
            <div class="alert alert-success">
                Pembayaran pesanan ini sudah lunas.
            </div>
        @endif

        <h6 class="fw-bold">Riwayat Pembayaran</h6>

        @forelse($p->pembayaran as $b)
            <div class="mb-2">
                Bukti #{{ $b->id }} —
                <b>{{ $b->status }}</b>
                <a href="{{ asset('storage/'.$b->bukti) }}"
                   target="_blank">Lihat bukti</a>
            </div>
        @empty
            <p class="text-muted">Belum ada bukti bayar.</p>
        @endforelse

        @if(in_array($p->status, ['diterima', 'diproses', 'selesai']) && !$p->lunas())
            <hr>

            <form method="post"
                  action="/pelanggan/pesanan/{{ $p->id }}/bayar"
                  enctype="multipart/form-data"
                  class="mt-3">

                @csrf

                <label class="form-label fw-semibold">
                    Unggah Bukti Pembayaran
                </label>

                <input
                    type="file"
                    name="bukti"
                    accept="image/*"
                    class="form-control mb-3"
                    required
                >

                <button class="btn btn-success">
                    Unggah Bukti Bayar
                </button>
            </form>
        @endif

    </div>
</div>
@endsection
