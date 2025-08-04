<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Opds extends Model
{
    use HasFactory;

    protected $table        = 'm_opds';
    protected $primaryKey   = 'id';
}