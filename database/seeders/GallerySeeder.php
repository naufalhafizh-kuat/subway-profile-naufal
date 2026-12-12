<?php

namespace Database\Seeders;

use App\Models\Gallery;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['Italian B.M.T.', 'Sandwich klasik favorit pelanggan', 'images/menu/menu1.jpg'],
            ['Chicken Teriyaki', 'Ayam teriyaki manis gurih', 'images/menu/menu4.jpg'],
            ['Veggie Delite', 'Pilihan segar penuh sayuran', 'images/menu/menu8.jpg'],
            ['Spicy Italian Wrap', 'Wrap pedas dengan tortilla lembut', 'images/menu/menu9.jpg'],
        ];

        foreach ($items as [$title, $caption, $image]) {
            Gallery::create(compact('title', 'caption', 'image'));
        }
    }
}
