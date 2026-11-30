<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class DetailPesanan extends Model {
  protected $table = "detail_pesanan"; protected $guarded = [];
  function layanan() { return $this->belongsTo(Layanan::class); }
  function mesin() { return $this->belongsTo(Mesin::class); }
}
