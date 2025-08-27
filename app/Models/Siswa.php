<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $table = 'siswas';
    protected $fillable = ['nip', 'nama_siswa', 'kelas', 'password'];
    protected $guarded = ['id'];
}
