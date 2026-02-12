<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Http\Controllers\AdminController;
Route::post('/simpan-pesanan', [AdminController::class, 'store']);

// 1. Halaman Utama Pelanggan
Route::get('/order', function () {
    return view('order');
});

// 3. Halaman Admin Dashboard
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->middleware('auth');

// 4. Halaman Admin (Detail Pesanan)
Route::get('/admin/pesanan', [AdminController::class, 'index']);



// 4. Proses Order: Simpan ke tabel 'order' dan 'identitas'
Route::post('/proses-order', function (Request $request) {
    \Log::info('Proses order called', $request->all());

    // Simpan data identitas pelanggan
    $identitas = \App\Models\Identitas::create([
        'nama' => $request->nama,
        'no_hp' => $request->no_hp,
        'email' => $request->email,
        'alamat' => $request->alamat, // Tambahkan alamat
    ]);
    try {
        $data = $request->json()->all();
        \Log::info('JSON data', $data);

        // Simpan identitas pelanggan (gunakan firstOrCreate untuk menghindari duplikat)
        $identitas = DB::table('identitas')->where('nama', $data['nama'])->first();
        if (!$identitas) {
            $identitasId = DB::table('identitas')->insertGetId([
                'nama'  => $data['nama'],
                'no_hp' => $data['no_hp'],
                'email' => $data['email'],
            ]);
            \Log::info('Identitas inserted', ['id' => $identitasId]);
        } else {
            $identitasId = $identitas->id;
            // Update data identitas jika sudah ada
            DB::table('identitas')->where('id', $identitasId)->update([
                'no_hp' => $data['no_hp'],
                'email' => $data['email'],
            ]);
            \Log::info('Identitas updated', ['id' => $identitasId]);
        }

        // Simpan pesanan
        $id = DB::table('order')->insertGetId([
            'nama'              => $data['nama'],
            'tanggal_pesanan'   => now(),
            'no_meja'           => $data['no_meja'],
            'menu'              => json_encode($data['cart']),
            'total_harga'       => $data['total_harga'],
            'status_pesanan'    => 'Pending',
            'metode_pembayaran' => $data['metode_pembayaran'] ?? 'Tunai',
        ]);
        \Log::info('Order inserted', ['id' => $id]);

        return response()->json(['success' => true, 'id' => $id]);
    } catch (\Exception $e) {
        \Log::error('Error in proses-order', ['message' => $e->getMessage()]);
        return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
    }
});

// 5. Update Status: Mengubah 'Pending' menjadi 'Selesai'
Route::post('/update-status/{id}', function ($id) {
    try {
        DB::table('order')
            ->where('id', $id)
            ->update(['status_pesanan' => 'Selesai']);

        return response()->json(['success' => true]);
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
    }
});

// 6. Konfirmasi Pesanan: Mengubah status menjadi 'Confirmed'
Route::post('/konfirmasi/{id}', function ($id) {
    try {
        DB::table('order')
            ->where('id', $id)
            ->update(['status_pesanan' => 'Confirmed']);

        return response()->json(['success' => true]);
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
    }
});

// 7. Bayar Pesanan: Mengubah status menjadi 'Paid'
Route::post('/bayar/{id}', function ($id) {
    try {
        DB::table('order')
            ->where('id', $id)
            ->update(['status_pesanan' => 'Paid']);

        return response()->json(['success' => true]);
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
    }
});

// 8. Check Status Pesanan
Route::get('/check-status/{id}', function ($id) {
    try {
        $order = DB::table('order')->where('id', $id)->first();
        if ($order) {
            return response()->json(['status' => $order->status_pesanan]);
        } else {
            return response()->json(['status' => 'Not Found'], 404);
        }
    } catch (\Exception $e) {
        return response()->json(['status' => 'Error'], 500);
    }
});
Route::get('/', function () {
    $menus = DB::table('menu')->get();

    // Hitung menu yang paling banyak dipesan dari JSON data di tabel order
    $menuCounts = [];
    $orders = DB::table('order')->whereNotNull('menu')->where('menu', '!=', '')->get();

    foreach ($orders as $order) {
        $cartItems = json_decode($order->menu, true);
        if (is_array($cartItems)) {
            foreach ($cartItems as $item) {
                $menuName = $item['name'] ?? '';
                $quantity = $item['quantity'] ?? 1;
                if (!isset($menuCounts[$menuName])) {
                    $menuCounts[$menuName] = 0;
                }
                $menuCounts[$menuName] += $quantity;
            }
        }
    }

    // Urutkan berdasarkan jumlah pesanan terbanyak
    arsort($menuCounts);
    $topMenuNames = array_slice(array_keys($menuCounts), 0, 3);

    // Ambil objek menu lengkap untuk top 3
    $topMenus = DB::table('menu')
        ->whereIn('menu', $topMenuNames)
        ->get();

    return view('welcome', compact('menus', 'topMenus'));
});

// Menampilkan form login
Route::get('/login', [AdminController::class, 'showLogin'])->name('login');

// Memproses input login
Route::post('/login', [AdminController::class, 'login']);

// Logout
Route::get('/logout', [AdminController::class, 'logout']);


Route::middleware(['auth'])->group(function () {

    // Halaman rincian pesanan (hanya bisa dibuka jika sudah login)
    Route::get('/admin/pesanan', [AdminController::class, 'index']);

    // Halaman Data Pelanggan
    Route::get('/admin/data-pelanggan', [AdminController::class, 'data_pelanggan']);

    // Halaman Menu Terpopuler
    Route::get('/admin/menu', [AdminController::class, 'topMenus']);

});
