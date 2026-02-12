<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard Admin | CoffeeTime</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-brown: #c67c4e;
            --light-bg: #fdf5e6;
            --card-bg: #fff;
            --text-dark: #4a3427;
            --success: #28a745;
            --warning: #ffc107;
            --danger: #dc3545;
            --shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background: var(--light-bg); min-height: 100vh; display: flex; }
        .sidebar {width: 250px; background: var(--card-bg); min-height: 100vh; padding: 30px 20px; box-shadow: var(--shadow); position: fixed; left: 0; top: 0; display: flex; flex-direction: column; justify-content: space-between; }
        .sidebar .nav-buttons { display: flex; flex-direction: column; gap: 20px; }
        .sidebar .nav-btn { background: var(--primary-brown); color: white; padding: 10px 15px; text-decoration: none; border-radius: 8px; font-weight: 500; display: flex; align-items: center; gap: 10px; width: 100%; justify-content: flex-start; }
        .sidebar .nav-btn:hover { background: #a3633b; }
        .sidebar .logout-btn { background: none; color: var(--danger); padding: 10px 15px; text-decoration: none; border-radius: 8px; display: flex; align-items: center; gap: 10px; width: 100%; justify-content: flex-start; }
        .sidebar .logout-btn:hover { background: rgba(220, 53, 69, 0.1); }
        .main-content { margin-left: 250px; padding: 30px; flex: 1; }
        .dashboard-header { text-align: left; margin-bottom: 40px; }
        .dashboard-header h1 { color: #a3633b ; font-size: 2.5rem; }

        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 25px; margin-bottom: 40px; }
        .stat-card { background: var(--card-bg); padding: 30px; border-radius: 20px; box-shadow: var(--shadow); display: flex; align-items: center; justify-content: space-between; border-left: 5px solid var(--primary-brown); }

        .recent-orders-section { background: var(--card-bg); border-radius: 20px; padding: 30px; box-shadow: var(--shadow); }
        .orders-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .orders-table th { background: #f8f5f0; padding: 15px; text-align: left; color: var(--text-dark); font-weight: 600; }
        .orders-table td { padding: 15px; border-bottom: 1px solid #f0f0f0; color: var(--text-dark); }

        /* Style tombol tahap 1 */
        .btn-status-pending { 
            background: var(--warning); color: #856404; padding: 8px 15px; border-radius: 20px; 
            font-weight: 600; border: none; cursor: pointer; transition: 0.3s; 
        }
        
        /* Style tombol tahap 2 */
        .btn-status-selesaikan {
            background: var(--success); color: white; padding: 8px 15px; border-radius: 20px;
            font-weight: 600; border: none; cursor: pointer; transition: 0.3s;
        }
        
        .logout-btn { background: var(--danger); color: white; padding: 12px 30px; text-decoration: none; border-radius: 25px; display: inline-flex; align-items: center; gap: 8px; }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="nav-buttons">
            <h2><i class="fas fa-tachometer-alt"></i> Dashboard</h2>
            <a href="/admin/pesanan" class="nav-btn"><i class="fas fa-list"></i>Detail Pesanan</a>
            <a href="/admin/data-pelanggan" class="nav-btn"><i class="fas fa-list"></i>Data Pelanggan</a>
            <a href="/admin/menu" class="nav-btn"><i class="fas fa-list"></i>Menu Terfavorite</a>
        </div>
        <div class ="keluar">
        <div style="text-align: center; margin-top: 40px;">
            <a href="/logout" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Keluar</a>
        </div>
    </div>
    </div>

    <div class="main-content">
        <div class="dashboard-header">
            <h1>KocakCoffee</h1>
            <p>Dashboard Admin</p>
        </div>
    
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-info">
                    <h3 style="font-size: 2.2rem; color: var(--primary-brown);">{{ $all_stats->count() }}</h3>
                    <p>Total Pesanan</p>
                </div>
                <i class="fas fa-shopping-cart" style="color: var(--primary-brown); font-size: 2rem;"></i>
            </div>
            <div class="stat-card" style="border-left-color: var(--success);">
                <div class="stat-info">
                    <h3 style="font-size: 2.2rem; color: var(--success);">Rp{{ number_format($all_stats->where('status_pesanan', 'Selesai')->sum('total_harga'), 0, ',', '.') }}</h3>
                    <p>Total Pendapatan</p>
                </div>
                <i class="fas fa-money-bill-wave" style="color: var(--success); font-size: 2rem;"></i>
            </div>

            <div class="stat-card" style="border-left-color: var(--warning);">
                <div class="stat-info">
                    <h3 style="font-size: 2.2rem; color: var(--warning);">{{ $orders->count() }}</h3>
                    <p>Antrean Sekarang</p>
                </div>
                <i class="fas fa-clock" style="color: var(--warning); font-size: 2rem;"></i>
            </div>
        </div>

        <div class="recent-orders-section">
            <h2>Pesanan Terbaru</h2>
            <table class="orders-table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Tanggal & Waktu</th>
                        <th>No. Meja</th>
                        <th>Menu</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                    <tr id="order-row-{{ $order->id }}">
                        <td>{{ $order->nama }}</td>
                        <td>{{ \Carbon\Carbon::parse($order->tanggal_pesanan)->format('d/m/Y H:i') }}</td>
                        <td>{{ $order->no_meja }}</td>
                        <td>
                            @if($order->menu)
                                @php
                                $menus = json_decode($order->menu, true);
                                @endphp
                                @if(is_array($menus) && !empty($menus))
                                    @foreach($menus as $menu)
                                        @if(isset($menu['name']) && isset($menu['quantity']))
                                            {{ $menu['name'] }} ({{ $menu['quantity'] }}x)<br>
                                        @endif
                                    @endforeach
                                @else
                                    Menu tidak valid
                                @endif
                            @else
                                Menu
                            @endif
                        </td>
                        <td>Rp{{ number_format($order->total_harga, 0, ',', '.') }}</td>
                        <td id="action-cell-{{ $order->id }}">
                            <button onclick="ubahKeSelesai({{ $order->id }})" class="btn-status-pending">
                                <i class="fas fa-clock"></i> Pending
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 40px;">Semua pesanan sudah diselesaikan! </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        
    </div>

    <script>
        // Fungsi Tahap 1: Mengubah tombol Pending menjadi Selesaikan (Tanpa hapus data dulu)
        function ubahKeSelesai(orderId) {
            const cell = document.getElementById(`action-cell-${orderId}`);
            cell.innerHTML = `
                <button onclick="konfirmasiFinal(${orderId})" class="btn-status-selesaikan">
                    <i class="fas fa-check"></i> Selesaikan
                </button>
            `;
        }

        // Fungsi Tahap 2: Kirim data ke database dan hilangkan baris (Gambar 3 & 8)
        function konfirmasiFinal(orderId) {
            if (confirm('Selesaikan pesanan ini?')) {
                fetch(`/update-status/${orderId}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Content-Type': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const row = document.getElementById(`order-row-${orderId}`);
                        row.style.transition = '0.5s';
                        row.style.opacity = '0';
                        setTimeout(() => {
                            row.remove();
                            location.reload(); // Refresh untuk update statistik pendapatan
                        }, 500);
                    }
                })
                .catch(error => console.error('Error:', error));
            }
        }
    </script>
</body>
</html>