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
        Schema::create('laporans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('masyarakat_id');
            $table->foreignId('petugas_id');
            $table->foreignId('kategori_id');
            $table->string('judul');
            $table->longText('isi_laporan');
            $table->longText('lokasi');
            $table->string('foto')->nullable();
            $table->enum('status', ['Proses', 'Selesai']);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporans');
    }
};
