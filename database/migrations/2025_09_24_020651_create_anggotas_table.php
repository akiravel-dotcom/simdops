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
        Schema::create('anggotas', function (Blueprint $table) {
            $table->id(); // Kolom ID (Primary Key)
            $table->string('no_anggota')->unique(); // Nomor unik anggota
            $table->string('nama_lengkap'); // Nama lengkap
            $table->text('alamat'); // Alamat
            $table->string('no_telp'); // Nomor telepon
            $table->string('email')->unique(); // Email unik
            $table->date('tanggal_bergabung'); // Tanggal bergabung
            $table->timestamps(); // Otomatis membuat kolom created_at & updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('anggotas');
    }
};