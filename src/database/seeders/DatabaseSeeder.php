<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\{User, Layanan, Mesin};
class DatabaseSeeder extends Seeder {
  function run(): void {
    User::create(['name' => 'Admin LaundryGo', 'email' => 'admin@laundrygo.test', 'password' => 'password', 'role' => 'admin', 'no_ponsel' => '081200000000', 'alamat' => 'Outlet LaundryGo']);
    User::create(['name' => 'Pelanggan Demo', 'email' => 'pelanggan@laundrygo.test', 'password' => 'password', 'role' => 'pelanggan', 'no_ponsel' => '081211111111', 'alamat' => 'Jember']);
    Layanan::create(['nama' => 'Cuci + Kering Kiloan', 'tipe' => 'kiloan', 'tarif' => 7000, 'estimasi_jam' => 24, 'deskripsi' => 'Per kg']);
    Layanan::create(['nama' => 'Cuci Satuan (Jaket/Selimut)', 'tipe' => 'satuan', 'tarif' => 20000, 'estimasi_jam' => 48, 'deskripsi' => 'Per pcs']);
    foreach ([1, 2, 3, 4] as $i) Mesin::create(['kode' => "MC-0$i", 'nama' => "Mesin Cuci $i", 'tipe' => $i < 3 ? 'Front Load 8kg' : 'Top Load 10kg']);
  }
}
