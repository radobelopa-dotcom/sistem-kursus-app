<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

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

    public function jumlahTerisi(): int
    {
        return $this->pendaftarans()
            ->where('status', Pendaftaran::STATUS_TERVERIFIKASI)
            ->count();
    }

    public function sisaKuota(): int
    {
        return $this->sisa_kuota;
    }

    public function kuotaPenuh(): bool
    {
        return $this->sisaKuota() === 0;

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

    public function getSisaKuotaAttribute(): int
    {
        $terisi = array_key_exists('terisi_count', $this->attributes)
            ? (int) $this->attributes['terisi_count']
            : $this->jumlahTerisi();

        return max(0, (int) $this->kuota - $terisi);
    }

    public function scopeDenganTerisi(Builder $query): Builder
    {
        return $query->withCount([
            'pendaftarans as terisi_count' => fn ($q) => $q->where('status', Pendaftaran::STATUS_TERVERIFIKASI),
        ]);
    }
}
