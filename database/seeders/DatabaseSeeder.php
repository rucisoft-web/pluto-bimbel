<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /** php artisan migrate --seed : katalog + bank soal; tambahkan DemoSeeder untuk data demo lengkap. */
    public function run(): void
    {
        $this->call(CatalogSeeder::class);
        if (config('bimbel.demo_login') || app()->environment('local')) {
            $this->call(DemoSeeder::class);
        } else {
            $this->call(ContentSeeder::class);
        }
    }
}
