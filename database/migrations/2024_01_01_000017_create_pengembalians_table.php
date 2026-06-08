<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengembalians', function (Blueprint $table) {
            $table->id();
            $table->string('no_pengembalian', 30)->unique();
            $table->foreignId('peminjaman_id')->constrained('peminjamans')->onDelete('restrict');
            $table->foreignId('user_id')->constrained('users')->onDelete('restrict'); // petugas
            $table->date('tanggal_pengembalian');
            $table->enum('kondisi_barang', ['baik', 'rusak_ringan', 'rusak_berat', 'hilang'])->default('baik');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengembalians');
    }
};
