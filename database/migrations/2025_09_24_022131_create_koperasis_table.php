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
        Schema::create('koperasis', function (Blueprint $table) {
            $table->id();

            // A. Identitas Koperasi
            $table->string('nama_koperasi'); // Dari name="nama"
            $table->string('no_badan_hukum')->nullable(); // Dari name="badan_hukum"
            $table->year('tahun_berdiri')->nullable(); // Dari name="tahun"
            $table->string('jenis_koperasi')->nullable(); // Dari name="jenis"
            $table->string('status')->nullable(); // Dari name="status"
            $table->text('alamat')->nullable(); // Dari name="alamat"
            $table->string('latitude')->nullable();
            $table->string('longitude')->nullable();
            $table->string('kontak')->nullable(); // Dari name="kontak"

            // B. Data Keanggotaan
            $table->integer('anggota_l')->default(0); // Dari id="anggota_l"
            $table->integer('anggota_p')->default(0); // Dari id="anggota_p"
            $table->integer('total_anggota')->default(0); // Dari id="total_anggota"
            $table->string('pertumbuhan_anggota')->nullable(); // Dari name="pertumbuhan"
            $table->text('struktur_kepengurusan')->nullable(); // Dari name="kepengurusan"

            // C. Data Usaha & Keuangan
            $table->string('usaha_utama')->nullable(); // Dari name="usaha_utama"
            $table->string('usaha_tambahan')->nullable(); // Dari name="usaha_tambahan"
            $table->string('modal_sendiri')->nullable(); // Dari name="modal_sendiri"
            $table->string('modal_pinjaman')->nullable(); // Dari name="modal_pinjaman"
            $table->string('aset')->nullable(); // Dari name="aset"
            $table->string('simpanan_wajib')->nullable(); // Dari name="simpanan"
            $table->string('pinjaman_anggota')->nullable(); // Dari name="pinjaman"
            $table->string('shu_terakhir')->nullable(); // Dari name="shu"

            // D. Data Kelembagaan
            $table->string('rat')->nullable(); // Dari name="rat"
            $table->string('pelatihan_anggota')->nullable(); // Dari name="pelatihan"
            $table->text('kerjasama')->nullable(); // Dari name="kerjasama"
            
            // E. Data Tenaga Kerja
            $table->integer('pegawai_tetap')->default(0); // Dari name="pegawai_tetap"
            $table->integer('pegawai_tidak_tetap')->default(0); // Dari name="pegawai_tidak_tetap"
            $table->text('pendidikan_pegawai')->nullable(); // Dari name="pendidikan"

            // F. Catatan Tambahan
            $table->text('catatan')->nullable(); // Dari name="catatan"

            $table->timestamps(); // created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('koperasis');
    }
};