<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kegiatan extends Model
{
    protected $table = 'kegiatans'; // kalau nama tabelnya beda dari plural model, baru aktifkan ini

    protected $fillable = [
        'siswa_id',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'kegiatan',
        'dokumentasi',
        'catatan_pembimbing'
    ];

    // Relasi ke model Siswa (setiap kegiatan dimiliki oleh satu siswa)
    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }
}
