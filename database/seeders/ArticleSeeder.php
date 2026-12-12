<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $articles = [
            [
                'title' => 'Tips Memilih Sandwich yang Lebih Sehat',
                'slug' => 'tips-memilih-sandwich-yang-lebih-sehat',
                'content' => "Perbanyak sayuran segar, pilih isian protein tanpa lemak seperti ayam atau tuna, dan batasi saus yang tinggi kalori.\n\nMenu Veggie Delite dapat menjadi pilihan ringan dengan kalori yang rendah.",
                'image' => 'images/menu/menu8.jpg',
            ],
            [
                'title' => 'Racik Sandwich Favoritmu Sendiri',
                'slug' => 'racik-sandwich-favoritmu-sendiri',
                'content' => "Mulai dari memilih roti, isian, keju, sayuran, hingga saus, semuanya bisa disesuaikan dengan selera.\n\nSampaikan pilihanmu kepada petugas dan sandwich akan dibuat langsung di depanmu.",
                'image' => 'images/menu/menu4.jpg',
            ],
            [
                'title' => 'Mengenal Varian Wrap untuk Makan Siang',
                'slug' => 'mengenal-varian-wrap-untuk-makan-siang',
                'content' => "Wrap menggunakan tortilla lembut sebagai pengganti roti sehingga praktis dibawa ke mana saja.\n\nTersedia pilihan Spicy Italian Wrap dan Chicken Slice Wrap.",
                'image' => 'images/menu/menu9.jpg',
            ],
        ];

        foreach ($articles as $article) {
            Article::create($article + ['is_published' => true]);
        }
    }
}
