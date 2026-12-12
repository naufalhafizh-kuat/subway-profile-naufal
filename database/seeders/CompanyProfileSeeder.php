<?php

namespace Database\Seeders;

use App\Models\CompanyProfile;
use Illuminate\Database\Seeder;

class CompanyProfileSeeder extends Seeder
{
    public function run(): void
    {
        CompanyProfile::create([
            'name' => 'Subway Indonesia',
            'tagline' => 'Eat Fresh, Live Fresh',
            'about' => "Subway adalah salah satu merek restoran cepat saji terbesar di dunia yang terkenal dengan sandwich submarine, wrap, dan salad segar.\n\nDi Indonesia, kami berkomitmen untuk terus menyajikan makanan lezat, bergizi, dan dibuat secara kustom langsung di depan pelanggan.",
            'address' => 'Isi alamat outlet Subway di sini',
            'phone' => 'Isi nomor telepon outlet',
            'email' => 'Isi email resmi',
            'operating_hours' => 'Setiap hari, 10.00 - 22.00 WIB',
        ]);
    }
}
