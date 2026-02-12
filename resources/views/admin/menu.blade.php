<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Menu Terpopuler</title>
    <link rel="stylesheet" href="{{ asset('app.css') }}">
    <style>
        .table-container { 
            background: white; 
            border-radius: 8px; 
            box-shadow: 0 2px 10px rgba(0,0,0,0.1); 
            overflow: hidden; 
            margin-top: 20px;
        }
        table { width: 100%; border-collapse: collapse; }
        th { background: #c67c4e; color: white; padding: 15px; text-align: left; }
        td { padding: 15px; border-bottom: 1px solid #eee; color: #333; }
        .rank-col { text-align: center; width: 80px; font-weight: bold; color: #c67c4e; }

        /* Tombol Hero sesuai desain awal kamu */
        .btn-hero {
            background-color: #c67c4e;
            color: white;
            padding: 12px 24px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            display: inline-block;
            transition: 0.3s;
        }
        .btn-hero:hover {
            background-color: #a45d36;
        }
    </style>
</head>
<body style="background-color: #fdf8f4; padding: 40px;">

    <div style="max-width: 800px; margin: auto;">
        <div style="text-align: center; margin-bottom: 30px;">
            <h2 style="color: #4a3427;">Menu Terpopuler</h2>
        </div>
        
        <div style="text-align: right; margin-bottom: 20px;">
            <a href="/admin/dashboard" class="btn-hero">
                Kembali ke Dashboard
            </a>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th class="rank-col">Ranking</th>
                        <th>Nama Menu</th>
                        <th>Jumlah Pesanan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($topMenus as $index => $item)
                    <tr>
                        <td class="rank-col">{{ $index + 1 }}</td>
                        <td>{{ $item->menu ?? 'Menu Belum Terdata' }}</td>
                        <td><strong>{{ $item->total_pesanan }}</strong> Pesanan Terjual</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" style="text-align: center; padding: 40px; color: #999;">
                            Belum ada histori pesanan yang masuk ke database.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>