<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kursus extends Model
{
    protected $table = 'kursus';

    public function jadwalKelas(): HasMany
    {
        return $this->hasMany(JadwalKelas::class, 'kursus_id');
    }

    public function kategoriKursus(): BelongsTo
    {
        return $this->belongsTo(KategoriKursus::class, 'kategori_kursus_id');
    }

    protected $fillable = [
        'nama_kursus',
        'deskripsi',
        'harga',
        'durasi_minggu',
        'status',
        'kategori_kursus_id',
    ];
}
