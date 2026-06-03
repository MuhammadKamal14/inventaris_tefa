<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peminjaman', function (Blueprint $table) {
            $table->id();

            $table->foreignId('peminjam_id')
                  ->constrained('peminjam')
                  ->onDelete('cascade');

            $table->foreignId('barang_id')
                  ->constrained('barang')
                  ->onDelete('cascade');

            $table->date('tanggal_pinjam');
            $table->date('tanggal_kembali')->nullable();
            $table->integer('jumlah_pinjam');

            // Hanya 2 status sesuai soal
            $table->enum('status_peminjaman', ['dipinjam', 'dikembalikan'])
                  ->default('dipinjam');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peminjaman');
    }
};
