<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class KoperasiFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama_koperasi' => 'Koperasi ' . fake()->company(),
            'no_badan_hukum' => fake()->unique()->numerify('BH-#####-####'),
            'tahun_berdiri' => fake()->year(),
            // PERBAIKAN DI SINI: Kita bungkus hasilnya dengan array []
            'jenis_koperasi' => [fake()->randomElement(['Simpan Pinjam', 'Konsumsi', 'Produksi', 'Serba Usaha'])],
            'status' => fake()->randomElement(['Aktif', 'Tidak Aktif']),
            'alamat' => fake()->address(),
            'latitude' => fake()->latitude(),
            'longitude' => fake()->longitude(),
            'kontak' => fake()->phoneNumber(),
            'anggota_l' => fake()->numberBetween(10, 100),
            'anggota_p' => fake()->numberBetween(10, 100),
            'total_anggota' => fn (array $attributes) => $attributes['anggota_l'] + $attributes['anggota_p'],
            'pertumbuhan_anggota' => fake()->numerify('## orang'),
            'struktur_kepengurusan' => 'Ketua: ' . fake()->name() . ', Bendahara: ' . fake()->name(),
            'usaha_utama' => fake()->bs(),
            'aset' => fake()->numerify('Rp ###.###.###'),
            'shu_terakhir' => fake()->numerify('Rp ##.###.###'),
            'rat' => fake()->randomElement(['Dilaksanakan', 'Tidak Dilaksanakan']),
            'pelatihan_anggota' => fake()->randomElement(['Ada', 'Tidak Ada']),
            'pegawai_tetap' => fake()->numberBetween(1, 10),
            'pegawai_tidak_tetap' => fake()->numberBetween(1, 10),
        ];
    }
}