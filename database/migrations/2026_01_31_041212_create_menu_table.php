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
        Schema::create('menu', function (Blueprint $table) {
            $table->integer('id')->autoIncrement(); // Pengganti id
            $table->string('menu', 64)->nullable()->index();
            $table->decimal('harga', 10, 2);
            // Jangan tambahkan $table->timestamps() jika tidak ingin ada created_at/updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menu');
    }
};