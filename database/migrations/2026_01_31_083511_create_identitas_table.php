<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('identitas', function (Blueprint $table) {
            $table->id(); // ID otomatis sebagai Primary Key
            $table->string('nama', 255); // Kolom Nama
            $table->string('no_hp', 20);  // Kolom No Telp
            $table->string('email', 255); // Kolom Email
            $table->string('alamat', 255); // Kolom Email
            $table->timestamps(); // Menambahkan created_at & updated_at agar tidak error
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('identitas');
    }
};