<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rangkuman Pesanan | CoffeeTime</title>
    <link rel="stylesheet" href="{{ asset('baru.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Tombol Kembali ke Dashboard */
        .btn-back {
            background: #c67c4e;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: 0.3s;
        }
        .btn-back:hover { background: #a3633b; transform: translateX(-5px); }
        
        /* Merapikan tabel agar mirip desain dashboard */
        .table-container { max-width: 1100px; margin: 30px auto; background: white; padding: 30px; border-radius: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        h1 { color: #4a3427; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background: #f8f5f0; padding: 15px; text-align: left; color: #4a3427; border-bottom: 2px solid #c67c4e; }
        td { padding: 15px; border-bottom: 1px solid #eee; color: #666; }
    </style>
</head>
<body>

    <div class="table-container">
        <header style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #eee; padding-bottom: 20px;">
            <div>
                <h1>Rangkuman Pesanan</h1>
                <p style="color: #888; font-size: 14px;">Histori seluruh transaksi yang sudah selesai.</p>
            </div>
            <a href="/admin/dashboard" class="btn-back">
                <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
            </a>
        </header>

        <nav style="margin-top: 20px; display: flex; justify-content: space-between; align-items: center;">
            <button onclick="location.reload()" class="btn-tambah" style="border: none; cursor: pointer; background: #f0f0f0; color: #444; padding: 8px 15px; border-radius: 5px;">
                <i class="fas fa-sync-alt"></i> Segarkan Data
            </button>
            <span style="color: #666; font-size: 13px; font-style: italic;">
                Laporan per: {{ date('d M Y, H:i') }}
            </span>
        </nav>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Pelanggan</th>
                    <th>Tanggal</th>
                    <th>Menu Pesanan</th>
                    <th>Total Harga</th>
                    <th>Metode</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $index => $order)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td><strong>{{ $order->nama }}</strong></td>
                    <td>{{ \Carbon\Carbon::parse($order->tanggal_pesanan)->format('d/m/Y H:i') }}</td>
                    <td>
                        @if($order->menu)
                            @php $menus = json_decode($order->menu, true); @endphp
                            @foreach($menus as $menu)
                                {{ $menu['name'] }} ({{ $menu['quantity'] }}x)<br>
                            @endforeach
                        @else
                            -
                        @endif
                    </td>
                    <td style="color: #28a745; font-weight: 600;">Rp{{ number_format($order->total_harga, 0, ',', '.') }}</td>
                    <td>
                        <span style="background: #e9ecef; padding: 4px 10px; border-radius: 15px; font-size: 11px;">
                            {{ $order->metode_pembayaran ?? 'Tunai' }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 50px; color: #999;">
                        Belum ada histori pesanan yang diselesaikan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 30px; padding-top: 20px; border-top: 1px solid #eee;">
            <p style="font-weight: 600; color: #4a3427;">Total Transaksi: {{ $orders->count() }}</p>
            <p style="font-size: 18px; font-weight: 700; color: #28a745;">
                Total Pendapatan: Rp{{ number_format($orders->sum('total_harga'), 0, ',', '.') }}
            </p>
        </div>
    </div>

</body>
</html>