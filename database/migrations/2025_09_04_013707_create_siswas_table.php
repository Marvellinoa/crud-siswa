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
        Schema::create('siswas', function (Blueprint $table) {
            $table->id(); // Primary Key (auto increment)
            $table->string('nama'); // Nama lengkap siswa
            $table->string('nis')->unique(); // Nomor Induk Siswa, harus unik
            $table->enum('gender', ['Laki-laki', 'Perempuan']); // Jenis kelamin
            $table->string('alamat'); // Alamat siswa
            $table->string('kontak'); // Nomor kontak/HP
            $table->string('email')->unique(); // Email siswa
            $table->string('foto')->nullable(); // Path/URL foto siswa
            $table->enum('status_lapor_pkl', ['Belum', 'Sudah'])->default('Belum'); // Status laporan PKL
            $table->timestamps(); // created_at & updated_at otomatis
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('siswas');
    }
};
