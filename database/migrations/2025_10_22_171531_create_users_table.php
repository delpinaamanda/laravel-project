<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nama Pegawai
            $table->string('email')->unique();
            $table->string('password');
            $table->string('phone')->nullable(); // Nomor Telepon
            $table->text('address')->nullable(); // Alamat
            $table->string('unit_kerja')->nullable(); // Unit Kerja
            $table->date('tanggal_masuk')->nullable(); // Tanggal Masuk
            $table->enum('role', ['admin', 'user'])->default('user'); // Role
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
