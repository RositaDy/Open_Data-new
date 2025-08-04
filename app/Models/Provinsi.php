<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Provinsi extends Model
{
    protected $table = 'provinsi'; // Sesuaikan dengan nama tabel di database
    protected $primaryKey   = 'id_provinsi';

    protected $fillable = [
        'id_provinsi',
        'nama_provinsi',
    ];

    public $timestamps = false;
}
