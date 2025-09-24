<?php

namespace Database\Seeders;

use App\Models\Koperasi;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Hapus komentar dan panggil User factory jika Anda butuh data user palsu
        // \App\Models\User::factory(10)->create();

        // Baris ini akan memanggil KoperasiFactory untuk membuat 50 data koperasi palsu
        Koperasi::factory(50)->create();
    }
}