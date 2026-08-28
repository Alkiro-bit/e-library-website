<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;
use Carbon\Carbon;

class Peminjaman extends Model
{
    protected $table = 'peminjaman';
    protected $primaryKey = 'id_transaksi';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_transaksi', 'nis', 'isbn', 'id_pegawai', 'kode_unik',
        'waktu_pengajuan', 'batas_waktu', 'durasi_hari', 'status'
    ];

    protected $casts = [
        'waktu_pengajuan' => 'datetime',
        'batas_waktu' => 'datetime',
        'durasi_hari' => 'integer',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->id_transaksi = 'TRX-' . Str::upper(Str::random(8));
            $model->kode_unik = Str::upper(Str::random(8));
            $model->waktu_pengajuan = now();
        });
    }

    public function anggota(): BelongsTo
    {
        return $this->belongsTo(Anggota::class, 'nis', 'nis');
    }

    public function buku(): BelongsTo
    {
        return $this->belongsTo(Buku::class, 'isbn', 'isbn');
    }

    public function pegawai(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class, 'id_pegawai', 'id_pegawai');
    }

    public function getSisaWaktuAttribute()
    {
        if (!$this->batas_waktu) {
            return null;
        }
        return Carbon::now()->diffForHumans($this->batas_waktu, true);
    }

    public function getIsTerlambatAttribute(): bool
    {
        if (!$this->batas_waktu) {
            return false;
        }
        return $this->status !== 'dikembalikan' && now()->greaterThan($this->batas_waktu);
    }
}