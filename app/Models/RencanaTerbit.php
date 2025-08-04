<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RencanaTerbit extends Model
{
    use HasFactory;

    protected $table        = 'rencana_terbit';
    protected $primaryKey   = 'id';
}