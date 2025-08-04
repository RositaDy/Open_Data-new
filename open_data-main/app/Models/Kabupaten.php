<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kabupaten extends Model
{
    protected $table = 'kabupaten'; // Sesuaikan dengan nama tabel di database

    protected $fillable = [
        'id_provinsi',
        'nama_provinsi',
        'id_kabupaten',
        'nama_kabupaten',
    ];

    public $timestamps = false;
}
