<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
  public function up(): void {
    Schema::table('users', function (Blueprint $t) {
      $t->string('no_ponsel', 20)->nullable(); $t->string('alamat')->nullable(); $t->string('role', 20)->default('pelanggan');
    });
    Schema::create('layanan', function (Blueprint $t) {
      $t->id(); $t->string('nama'); $t->enum('tipe', ['kiloan', 'satuan']); $t->unsignedInteger('tarif');
      $t->unsignedInteger('estimasi_jam')->default(24); $t->string('deskripsi')->nullable(); $t->timestamps();
    });
    Schema::create('mesin', function (Blueprint $t) {
      $t->id(); $t->string('kode')->unique(); $t->string('nama'); $t->string('tipe', 30);
      $t->string('status', 20)->default('tersedia'); $t->timestamps();
    });
    Schema::create('pesanan', function (Blueprint $t) {
      $t->id(); $t->string('kode')->unique(); $t->foreignId('user_id')->constrained()->cascadeOnDelete();
      $t->date('tanggal'); $t->unsignedBigInteger('total')->default(0);
      $t->string('status', 30)->default('menunggu_konfirmasi'); $t->string('catatan')->nullable(); $t->timestamps();
    });
    Schema::create('detail_pesanan', function (Blueprint $t) {
      $t->id(); $t->foreignId('pesanan_id')->constrained('pesanan')->cascadeOnDelete();
      $t->foreignId('layanan_id')->constrained('layanan'); $t->foreignId('mesin_id')->nullable()->constrained('mesin');
      $t->decimal('qty', 8, 2); $t->decimal('qty_aktual', 8, 2)->nullable(); $t->unsignedBigInteger('subtotal')->default(0); $t->timestamps();
    });
    Schema::create('pembayaran', function (Blueprint $t) {
      $t->id(); $t->foreignId('pesanan_id')->constrained('pesanan')->cascadeOnDelete();
      $t->string('metode', 20)->default('QRIS'); $t->string('bukti'); $t->unsignedBigInteger('total');
      $t->string('status', 20)->default('menunggu'); $t->timestamps();
    });
  }
  public function down(): void {
    foreach (['pembayaran','detail_pesanan','pesanan','mesin','layanan'] as $x) Schema::dropIfExists($x);
  }
};
