<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IkoStatistikSektoralCollects extends Model
{
    use HasFactory;

    protected $table        = 'iko_statistik_sektoral_collects';
    protected $primaryKey   = 'id';

    public function iko_statistik_sektoral(): BelongsTo
    {
        return $this->belongsTo(IkoStatistikSektorals::class, 'iko_statistik_sektoral_id');
    }
}
