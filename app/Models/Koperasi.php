<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // <-- BARIS INI DITAMBAHKAN
use Illuminate\Database\Eloquent\Model;

class Koperasi extends Model
{
    use HasFactory; // <-- DAN BARIS INI DITAMBAHKAN

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nama_koperasi',
        'no_badan_hukum',
        'tahun_berdiri',
        'jenis_koperasi',
        'status',
        'alamat',
        'latitude',
        'longitude',
        'kontak',
        'anggota_l',
        'anggota_p',
        'total_anggota',
        'pertumbuhan_anggota',
        'struktur_kepengurusan',
        'usaha_utama',
        'usaha_tambahan',
        'modal_sendiri',
        'modal_pinjaman',
        'aset',
        'simpanan_wajib',
        'pinjaman_anggota',
        'shu_terakhir',
        'rat',
        'pelatihan_anggota',
        'kerjasama',
        'pegawai_tetap',
        'pegawai_tidak_tetap',
        'pendidikan_pegawai',
        'catatan',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'jenis_koperasi' => 'array',
    ];
}