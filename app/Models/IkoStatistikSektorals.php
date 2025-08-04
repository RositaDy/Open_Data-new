<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IkoStatistikSektorals extends Model
{
    use HasFactory;

    protected $table        = 'iko_statistik_sektorals';
    protected $primaryKey   = 'id';

    public function opd(): BelongsTo
    {
        return $this->belongsTo(Opds::class, 'id_opd');
    }
}
