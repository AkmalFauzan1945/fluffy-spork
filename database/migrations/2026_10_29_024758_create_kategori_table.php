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
        Schema::create('produk', function (Blueprint $table) {
            $table->id();
            $table->string('kode_produk', 50)->unique();
            $table->string('nama_produk', 100);
            $table->decimal('harga', 12, 2);
            $table->integer('stok');
            
            // Foreign key ke tabel kategori dengan onDelete('cascade')
            $table->unsignedBigInteger('id_kategori');
            $table->foreign('id_kategori')
                  ->references('id')
                  ->on('kategori')
                  ->onDelete('cascade'); // Jika kategori dihapus, produk di dalamnya ikut terhapus otomatis

            // Jika menggunakan timestamps, biarkan atau sesuaikan dengan project Anda
            // $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produk');
    }
};