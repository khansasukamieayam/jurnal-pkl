<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
   
    protected $fillable = [
        'nama_kelas'
    ];

    public function kelasSiswa()
    {
        return $this->hasMany(Siswa::class, 'kelas_id');
    }
}
