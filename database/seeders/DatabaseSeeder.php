<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun admin (password disimpan dalam bentuk Hash)
        User::updateOrCreate(
            ['email' => 'admin@subway.test'],
            ['name' => 'Administrator', 'password' => Hash::make('admin12345')]
        );

        $this->call([
            CompanyProfileSeeder::class,
            MenuSeeder::class,
            ArticleSeeder::class,
            GallerySeeder::class,
        ]);
    }
}
