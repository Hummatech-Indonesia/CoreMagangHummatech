<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kategori_pelanggarans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pelanggaran');
            $table->enum('kategori', ['Ringan', 'Sedang', 'Berat']);
            $table->integer('bobot_poin')->default(0);
            $table->enum('status_master', ['Aktif', 'Nonaktif'])->default('Aktif');
            $table->text('sanksi_tindakan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kategori_pelanggarans');
    }
};
