<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dudi extends Model
{

  
       protected $fillable = [
        'nama_dudi',
        'bidang_usaha',
        'alamat',
        'direktur',
        'pembimbing',
        'no_telp',
    ];
    
    public function siswa()
    {
        return $this->hasMany(Siswa::class, 'dudi_id');
    }
}
