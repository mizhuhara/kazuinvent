<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('barang_rusaks', function (Blueprint $table) {
            $table->id();
            $table->string('no_laporan', 30)->unique();
            $table->foreignId('barang_id')->constrained('barangs')->onDelete('restrict');
            $table->foreignId('user_id')->constrained('users')->onDelete('restrict'); // pelapor
            $table->date('tanggal_laporan');
            $table->enum('jenis_kerusakan', ['fisik', 'fungsional', 'keduanya'])->default('fisik');
            $table->text('deskripsi_kerusakan');
            $table->string('foto_kerusakan')->nullable();
            $table->enum('status_penanganan', ['dilaporkan', 'diproses', 'diperbaiki', 'disposal'])->default('dilaporkan');
            $table->text('catatan_penanganan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barang_rusaks');
    }
};
