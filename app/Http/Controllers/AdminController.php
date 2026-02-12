<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth; // WAJIB TAMBAHKAN INI AGAR TIDAK ERROR
use \Carbon\Carbon;
use App\Models\Identitas;

class AdminController extends Controller
{
    // 1. Fungsi untuk menampilkan halaman login
    public function showLogin()
    {
        return view('login');
    }

    // 2. Fungsi untuk memproses data login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        // Menggunakan 'name' sesuai kolom di tabel users Anda
        if (Auth::attempt(['name' => $request->username, 'password' => $request->password])) {
            $request->session()->regenerate();
            return redirect()->intended('/admin/dashboard');
        }

        return back()->with('error', 'Username atau Password salah!');
    }

    // 3. DASHBOARD: Antrean Kerja Barista (Khusus Status Pending)
    public function dashboard()
    {
        // Ambil data dari tabel 'order' dengan status 'Pending'
        $orders = DB::table('order')
            ->where('status_pesanan', 'Pending')
            ->orderBy('tanggal_pesanan', 'asc') // Antrean pertama di atas
            ->get()
            ->map(function($order) {
                // Carbon digunakan agar format d/m/Y H:i di Blade berfungsi (Gambar 1)
                $order->tanggal_pesanan = Carbon::parse($order->tanggal_pesanan);
                return $order;
            });

        // Ambil statistik lengkap (Total Pendapatan & Total Pesanan)
        $all_stats = DB::table('order')->get();

        return view('admin.dashboard', compact('orders', 'all_stats'));
    }



    // 5. LIST PESANAN: Histori/Rangkuman yang sudah 'Selesai'
    public function index()
    {
        $orders = DB::table('order')
            ->where('status_pesanan', 'Selesai')
            ->orderBy('tanggal_pesanan', 'desc')
            ->get();

        return view('admin.list_pesanan', compact('orders'));
    }

    // 6. Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }



    // 7. Data Pelanggan
    public function data_pelanggan()
    {
        $identitas = Identitas::all();
        return view('admin.data', compact('identitas'));
    }

    // 8. Menu Terpopuler
    public function topMenus()
    {
        // Ambil semua pesanan yang memiliki data menu
        $orders = DB::table('order')
            ->whereNotNull('menu')
            ->where('menu', '!=', '')
            ->get();

        $menuCounts = [];

        foreach ($orders as $order) {
            try {
                $menuData = json_decode($order->menu, true);
                if (is_array($menuData) && !empty($menuData)) {
                    foreach ($menuData as $item) {
                        if (is_array($item)) {
                            $menuName = $item['name'] ?? $item['menu'] ?? '';
                            if (!empty($menuName)) {
                                if (!isset($menuCounts[$menuName])) {
                                    $menuCounts[$menuName] = 0;
                                }
                                $menuCounts[$menuName] += $item['quantity'] ?? 1;
                            }
                        }
                    }
                }
            } catch (\Exception $e) {
                // Skip invalid JSON data
                continue;
            }
        }

        // Urutkan berdasarkan jumlah pesanan terbanyak
        arsort($menuCounts);

        // Ambil top 10 atau semua jika kurang
        $topMenus = [];
        $rank = 1;
        foreach ($menuCounts as $menu => $count) {
            $topMenus[] = (object) [
                'menu' => $menu,
                'total_pesanan' => $count,
                'ranking' => $rank
            ];
            $rank++;
            if ($rank > 10) break; // Batasi top 10
        }

        return view('admin.menu', compact('topMenus'));
    }

}
