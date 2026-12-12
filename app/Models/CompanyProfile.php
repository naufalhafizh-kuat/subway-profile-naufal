<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyProfile extends Model
{
    protected $fillable = [
        'name', 'tagline', 'about', 'address', 'phone', 'email', 'operating_hours',
    ];

    /**
     * Ambil profil yang tersimpan; jika belum ada kembalikan nilai bawaan (tidak disimpan).
     */
    public static function current(): self
    {
        return static::first() ?? new static([
            'name' => 'Subway Indonesia',
            'tagline' => 'Eat Fresh, Live Fresh',
            'about' => 'Profil perusahaan belum diisi. Silakan isi melalui halaman admin.',
            'address' => '-',
            'phone' => '-',
            'email' => '-',
            'operating_hours' => '-',
        ]);
    }
}
