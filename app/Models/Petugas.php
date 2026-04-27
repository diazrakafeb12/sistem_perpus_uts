<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Petugas extends Model
{
    protected $fillable = [
        'nama',
        'email',
        'password',
        // hapus 'username' jika ada di sini tapi tidak dipakai
    ];

    protected $hidden = [
        'password',
    ];
}