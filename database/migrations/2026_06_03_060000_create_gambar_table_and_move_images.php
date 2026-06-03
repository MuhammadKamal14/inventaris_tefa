<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gambar', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('barang_id');
            $table->string('path');
            $table->timestamps();

            $table->foreign('barang_id')->references('id')->on('barang')->cascadeOnDelete();
        });

        $barangImages = DB::table('barang')->whereNotNull('gambar_barang')->get();

        foreach ($barangImages as $barang) {
            DB::table('gambar')->insert([
                'barang_id' => $barang->id,
                'path' => $barang->gambar_barang,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        Schema::table('barang', function (Blueprint $table) {
            $table->dropColumn('gambar_barang');
        });
    }

    public function down(): void
    {
        Schema::table('barang', function (Blueprint $table) {
            $table->string('gambar_barang')->nullable()->after('kategori_barang');
        });

        $gambarRows = DB::table('gambar')->get();

        foreach ($gambarRows as $gambar) {
            DB::table('barang')
                ->where('id', $gambar->barang_id)
                ->update(['gambar_barang' => $gambar->path]);
        }

        Schema::dropIfExists('gambar');
    }
};
