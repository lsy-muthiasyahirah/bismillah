<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('order', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->timestamp('tanggal_pesanan');
            $table->integer('no_meja');
            $table->text('menu');
            $table->decimal('total_harga', 10, 2);
            $table->string('status_pesanan')->default('Pending');
            $table->string('metode_pembayaran')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order');
    }
};
