<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $table = 'siswas';
   
    protected $fillable = [
        'user_id',
        'nisn',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'kelas_id',
        'dudi_id',
        'pembimbing_id',
        'foto',
    ];

    public function user()
    {
      return $this->belongsTo(User::class, 'user_id');  
    }

    public function pembimbing()
    {
        return $this->belongsTo(User::class, 'pembimbing_id');
    }

    public function kegiatan()
    {
        return $this->hasMany(Kegiatan::class, 'siswa_id');
    }

    public function absensi()
    {
        return $this->hasMany(Absensi::class, 'siswa_id');
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function Dudi()
    {
        return $this->belongsTo(Dudi::class, 'dudi_id');
    }
}
