<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Pesanan extends Model {
  protected $table = "pesanan"; protected $guarded = [];
  function user() { return $this->belongsTo(User::class); }
  function detail() { return $this->hasOne(DetailPesanan::class); }
  function pembayaran() { return $this->hasMany(Pembayaran::class); }
  function lunas() { return $this->pembayaran()->where("status", "lunas")->exists(); }
}
