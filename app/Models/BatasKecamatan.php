<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BatasKecamatan extends Model
{
    use HasFactory;

    protected $table        = 'batas_kecamatan';
    protected $primaryKey   = 'gid';
}
