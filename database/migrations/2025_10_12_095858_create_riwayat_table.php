<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nama Pegawai
            $table->string('email'); 
            $table->string('unit'); // Unit Kerja
            $table->string('aksi')->nullable(); // Aksi (misal tambah, edit, hapus)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat');
    }
};
