<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JadwalKelas extends Model
{
    protected $table = 'jadwal_kelas';

    public function kursus(): BelongsTo
    {
        return $this->belongsTo(Kursus::class, 'kursus_id');
    }

    public function instruktur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'instruktur_id');
    }

    public function pendaftarans(): HasMany
    {
        return $this->hasMany(Pendaftaran::class, 'jadwal_kelas_id');
    }

    protected $fillable = [
        'kursus_id',
        'instruktur_id',
        'nama_kelas',
        'hari',
        'jam_mulai',
        'jam_selesai',
        'kuota',
    ];
}
