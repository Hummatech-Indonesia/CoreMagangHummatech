<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pelanggaran_siswas', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('kategori_pelanggaran_id')->constrained('kategori_pelanggarans');
            $table->enum('kategori', ['Ringan', 'Sedang', 'Berat']);
            $table->date('tanggal_pelanggaran');
            $table->text('detail_durasi')->nullable();
            $table->string('bukti_file')->nullable();
            $table->string('dilaporkan_oleh');
            $table->enum('status', ['Sudah Selesai', 'Masih Tanggungan'])->default('Masih Tanggungan');
            $table->text('catatan_kepala_magang')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pelanggaran_siswas');
    }
};
