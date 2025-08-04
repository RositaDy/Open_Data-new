<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StatistikSektoral extends Model
{
    use HasFactory;

    protected $table        = 'dokumen_statistik_sektorals';
    protected $primaryKey   = 'id';
}
