<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class dosen extends Model
{
     protected $table = 'dosen';

    // Kolom yang bisa diisi mass-assignment
    protected $fillable = [
        'nama',
        'nid',
        'MataKuliah',
        'alamat'
    ];
}
