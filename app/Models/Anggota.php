<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Anggota extends Authenticatable
{
    protected $table = 'anggota';
    protected $primaryKey = 'nis';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['nis', 'nama_lengkap', 'kelas', 'password'];

    protected $hidden = ['password'];

    protected $casts = [
        'password' => 'hashed',
    ];

    public function peminjaman(): HasMany
    {
        return $this->hasMany(Peminjaman::class, 'nis', 'nis');
    }

    public function getPeminjamanAktifAttribute()
    {
        return $this->peminjaman()->whereIn('status', ['aktif', 'menunggu'])->get();
    }
}