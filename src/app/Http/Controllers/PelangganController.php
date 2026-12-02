<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Layanan;
use App\Models\Mesin;
use App\Models\Pesanan;
use App\Models\DetailPesanan;
use App\Models\Pembayaran;

class PelangganController extends Controller
{
    public function index()
    {
        return view('pelanggan.index', [
            'layanan' => Layanan::all(),
            'mesin' => Mesin::all(),
            'pesanan' => auth()->user()->pesanan()->latest()->get()
        ]);
    }

    public function store(Request $r)
    {
        $d = $r->validate([
            'layanan_id' => 'required|exists:layanan,id',
            'mesin_id' => 'required|exists:mesin,id',
            'qty' => 'required|numeric|min:0.1',
            'catatan' => 'nullable|max:255'
        ]);

        if (Mesin::find($d['mesin_id'])->status != 'tersedia') {
            return back()->withErrors('Mesin sedang tidak tersedia.');
        }

        $sub = (int) round(
            Layanan::find($d['layanan_id'])->tarif * $d['qty']
        );

        $p = Pesanan::create([
            'kode' => 'LG-' . strtoupper(Str::random(6)),
            'user_id' => auth()->id(),
            'tanggal' => now()->toDateString(),
            'total' => $sub,
            'catatan' => $d['catatan'] ?? null
        ]);

        DetailPesanan::create([
            'pesanan_id' => $p->id,
            'layanan_id' => $d['layanan_id'],
            'mesin_id' => $d['mesin_id'],
            'qty' => $d['qty'],
            'subtotal' => $sub
        ]);

        return redirect("/pelanggan/pesanan/{$p->id}")
            ->with('ok', 'Pesanan dikirim, menunggu konfirmasi admin.');
    }

    public function show(Pesanan $pesanan)
    {
        abort_unless($pesanan->user_id == auth()->id(), 403);

        return view('pelanggan.show', [
            'p' => $pesanan->load(
                'detail.layanan',
                'detail.mesin',
                'pembayaran'
            )
        ]);
    }

    public function bayar(Request $r, Pesanan $pesanan)
    {
        abort_unless($pesanan->user_id == auth()->id(), 403);

        $r->validate([
            'bukti' => 'required|image|max:2048'
        ]);

        Pembayaran::create([
            'pesanan_id' => $pesanan->id,
            'bukti' => $r->file('bukti')->store('bukti', 'public'),
            'total' => $pesanan->total
        ]);

        return back()->with(
            'ok',
            'Bukti bayar terkirim, menunggu verifikasi admin.'
        );
    }
}