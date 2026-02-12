<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'order';

    // Primary Key (Default adalah 'id', jadi baris ini opsional jika namanya 'id')
    protected $primaryKey = 'id';

    /**
     * Karena tabel Anda menggunakan 'tanggal_pesanan' (timestamp) 
     * tetapi tidak memiliki 'updated_at', sebaiknya matikan timestamp otomatis 
     * agar tidak error saat proses save/create.
     */
    public $timestamps = false;

    // Daftar kolom yang boleh diisi (Mass Assignment)
   protected $fillable = [
    'nama', 
    'tanggal_pesanan', 
    'no_meja',
    'menu',
    'total_harga', 
    'status_pesanan', 
    'metode_pembayaran'
    
];
}