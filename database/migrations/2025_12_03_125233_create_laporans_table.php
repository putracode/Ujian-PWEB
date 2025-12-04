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
            $table->foreignId('masyarakat_id')->constrained('masyarakats')->onDelete('cascade');
            $table->foreignId('petugas_id')->nullable()->constrained('petugas');
            $table->foreignId('kategori_id')->constrained('kategoris');
            $table->string('judul');
            $table->longText('isi_laporan');
            $table->longText('lokasi');
            $table->string('foto')->nullable();
            $table->enum('status', ['Pending', 'Proses', 'Selesai'])->default('Pending');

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
