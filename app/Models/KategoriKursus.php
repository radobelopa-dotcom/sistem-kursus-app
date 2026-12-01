<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriKursus extends Model
{
    protected $table = 'kategori_kursus';

    protected $fillable = [
        'nama',
        'deskripsi',
    ];

    public function kursus(): HasMany
    {
        return $this->hasMany(Kursus::class, 'kategori_kursus_id');
    }
}
