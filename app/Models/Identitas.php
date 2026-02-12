<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Identitas extends Model
{
    protected $table = 'identitas';
    protected $fillable = ['nama', 'no_hp', 'email', 'alamat']; // Izinkan kolom ini diisi
}