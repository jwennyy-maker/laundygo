<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\{Layanan, Mesin, Pesanan, Pembayaran, User};
class AdminController extends Controller {
  function index() {
    return view('admin.index', [
      'layanan' => Layanan::all(), 'mesin' => Mesin::all(), 'pesanan' => Pesanan::with('user')->latest()->get(),
      'pendapatan' => Pembayaran::where('status', 'lunas')->sum('total'), 'pelanggan' => User::where('role', 'pelanggan')->count(),
    ]);
  }
  function layananStore(Request $r) { Layanan::create($r->validate(['nama' => 'required', 'tipe' => 'required|in:kiloan,satuan', 'tarif' => 'required|integer|min:0', 'estimasi_jam' => 'required|integer|min:1', 'deskripsi' => 'nullable'])); return back(); }
  function layananDestroy(Layanan $layanan) { $layanan->delete(); return back(); }
  function mesinStore(Request $r) { Mesin::create($r->validate(['kode' => 'required|unique:mesin', 'nama' => 'required', 'tipe' => 'required'])); return back(); }
  function mesinStatus(Request $r, Mesin $mesin) { $mesin->update($r->validate(['status' => 'required|in:tersedia,dipakai,rusak'])); return back(); }
  function show(Pesanan $pesanan) { return view('admin.show', ['p' => $pesanan->load('user', 'detail.layanan', 'detail.mesin', 'pembayaran')]); }
  function qty(Request $r, Pesanan $pesanan) {
    $q = $r->validate(['qty_aktual' => 'required|numeric|min:0.1'])['qty_aktual'];
    $d = $pesanan->detail; $sub = (int) round($d->layanan->tarif * $q);
    $d->update(['qty_aktual' => $q, 'subtotal' => $sub]); $pesanan->update(['total' => $sub]);
    return back()->with('ok', 'Total dihitung ulang.');
  }
  function status(Request $r, Pesanan $pesanan) {
    $s = $r->validate(['status' => 'required|in:diterima,ditolak,diproses,selesai,diambil'])['status'];
    if ($s == 'diambil' && !$pesanan->lunas()) return back()->withErrors('Status "diambil" hanya bisa setelah pembayaran lunas.');
    $pesanan->update(['status' => $s]);
    if ($m = $pesanan->detail->mesin) {
      if ($s == 'diproses') $m->update(['status' => 'dipakai']);
      if (in_array($s, ['selesai', 'ditolak', 'diambil'])) $m->update(['status' => 'tersedia']);
    }
    return back()->with('ok', "Status: $s");
  }
  function verifikasi(Request $r, Pembayaran $pembayaran) { $pembayaran->update($r->validate(['status' => 'required|in:lunas,ditolak'])); return back(); }
}
