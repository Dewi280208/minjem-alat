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
    Schema::create('alat', function (Blueprint $table) {
        $table->id('id_alat');
        // Relasi ke tabel kategori
        $table->foreignId('id_kategori')->constrained('kategori', 'id_kategori')->onDelete('cascade');
        $table->string('nama_buku', 255);
        $table->integer('stok')->default(0);
        $table->string('status', 50);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alats');
    }
};
