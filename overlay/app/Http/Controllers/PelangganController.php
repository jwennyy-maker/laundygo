
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pelanggan | LaundryGo</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f0f9ff; color: #334155; }
        header {
            background: white; padding: 20px 6%;
            display: flex; justify-content: space-between;
            align-items: center; box-shadow: 0 2px 10px #dbeafe;
        }
        .logo { color: #269acb; font-size: 24px; font-weight: bold; }
        nav { display: flex; gap: 20px; align-items: center; }
        nav a { color: #64748b; text-decoration: none; font-size: 14px; }
        .logout { border: 0; background: #e0f2fe; color: #0284c7; padding: 10px 15px; border-radius: 10px; cursor: pointer; }
        main { max-width: 1100px; margin: 35px auto; padding: 0 20px; }
        .hero { background: linear-gradient(120deg, #54bce5, #398bd7); color: white; padding: 38px; border-radius: 22px; margin-bottom: 30px; }
        .hero h1 { font-size: 32px; margin: 12px 0; }
        .hero p { line-height: 1.6; }
        h2 { font-size: 21px; margin-bottom: 17px; }
        .grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 17px; margin-bottom: 32px; }
        .services { grid-template-columns: repeat(3, 1fr); }
        .card { background: white; padding: 22px; border-radius: 17px; box-shadow: 0 3px 12px #dbeafe; }
        .card h3 { margin: 12px 0 8px; }
        .price { color: #0284c7; font-weight: bold; margin-top: 12px; }
        .icon { font-size: 29px; }
        .section { margin-bottom: 32px; }
        input, select, textarea { width: 100%; padding: 11px; border: 1px solid #dbeafe; border-radius: 9px; margin-top: 7px; }
        label { display: block; font-size: 14px; margin-top: 14px; }
        .btn { display: inline-block; border: 0; background: #269acb; color: white; padding: 12px 18px; border-radius: 10px; cursor: pointer; text-decoration: none; margin-top: 18px; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th, td { padding: 14px 10px; border-bottom: 1px solid #e2e8f0; text-align: left; }
        th { color: #64748b; }
        .alert { background: #dcfce7; color: #166534; padding: 13px; border-radius: 10px; margin-bottom: 18px; }
        .error { color: #dc2626; font-size: 13px; margin-top: 5px; }
        footer { text-align: center; padding: 30px; color: #94a3b8; font-size: 13px; }
        @media(max-width: 700px) {
            .grid, .services { grid-template-columns: 1fr; }
            header { padding: 17px; }
            nav { gap: 10px; }
            .hero h1 { font-size: 25px; }
        }
    </style>
</head>
<body>

<header>
    <div class="logo">🫧 LaundryGo</div>
    <nav>
        <a href="/pelanggan">Dashboard</a>
        <a href="#pesanan">Pesanan</a>
        <form action="/logout" method="POST">
            @csrf
            <button class="logout">Keluar</button>
        </form>
    </nav>
</header>

<main>
    @if(session('ok'))
        <div class="alert">{{ session('ok') }}</div>
    @endif

    @if($errors->any())
        <div class="alert" style="background:#fee2e2;color:#991b1b">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <section class="hero">
        <p>WELCOME TO LAUNDRYGO 👋</p>
        <h1>Halo, {{ auth()->user()->name }}!</h1>
        <p>Laundry jadi lebih mudah. Pilih layanan dan nikmati pakaian bersih tanpa ribet.</p>
    </section>

    <section class="section">
        <h2>Layanan Laundry</h2>
        <div class="grid services">
            @forelse($layanan as $item)
                <div class="card">
                    <div class="icon">🫧</div>
                    <h3>{{ $item->nama }}</h3>
                    <p class="price">Rp{{ number_format($item->tarif, 0, ',', '.') }}</p>
                </div>
            @empty
                <div class="card">Belum ada layanan tersedia.</div>
            @endforelse
        </div>
    </section>

    <section class="section">
        <h2>Buat Pesanan Baru</h2>
        <div class="card">
            <form action="/pelanggan/pesanan" method="POST">
                @csrf

                <label>Pilih Layanan</label>
                <select name="layanan_id" required>
                    <option value="">-- Pilih layanan --</option>
                    @foreach($layanan as $item)
                        <option value="{{ $item->id }}">
                            {{ $item->nama }} - Rp{{ number_format($item->tarif, 0, ',', '.') }}
                        </option>
                    @endforeach
                </select>

                <label>Pilih Mesin</label>
                <select name="mesin_id" required>
                    <option value="">-- Pilih mesin --</option>
                    @foreach($mesin as $item)
                        @if($item->status == 'tersedia')
                            <option value="{{ $item->id }}">Mesin {{ $item->id }} - Tersedia</option>
                        @endif
                    @endforeach
                </select>

                <label>Berat Pakaian (kg)</label>
                <input type="number" name="qty" min="0.1" step="0.1" placeholder="Contoh: 2.5" required>

                <label>Catatan (opsional)</label>
                <textarea name="catatan" rows="3" placeholder="Catatan tambahan..."></textarea>

                <button type="submit" class="btn">Buat Pesanan</button>
            </form>
        </div>
    </section>

    <section class="section" id="pesanan">
        <h2>Riwayat Pesanan</h2>
        <div class="card" style="overflow-x:auto">
            <table>
                <thead>
                    <tr>
                        <th>Kode Pesanan</th>
                        <th>Tanggal</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pesanan as $item)
                        <tr>
                            <td>{{ $item->kode }}</td>
                            <td>{{ $item->tanggal }}</td>
                            <td>Rp{{ number_format($item->total, 0, ',', '.') }}</td>
                            <td>{{ $item->status ?? 'Menunggu konfirmasi' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">Belum ada pesanan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</main>

<footer>© 2026 LaundryGo — Your Laundry, Our Priority.</footer>

</body>
</html>
