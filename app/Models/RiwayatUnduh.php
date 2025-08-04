<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiwayatUnduh extends Model
{
    use HasFactory;

    protected $guarded = []; // Mengizinkan semua kolom dapat diisi massal

    protected $fillable = [
        'nama',
        'jenis_kelamin',
        'pekerjaan',
        'email',
        'keperluan',
        'resource_id',
        'resource_url',
        'asal_provinsi',
        'asal_kota',
    ];

    // Kolom yang ingin dijadikan nullable
    protected $nullable = [
        'package_id',
        'package_name',
        'package_title',
        'group_id',
        'group_name',
        'group_title',
        'organization_id',
        'organization_name',
        'organization_title',
    ];

    // Mengatur kolom yang diizinkan untuk diisi massal
    public function fill(array $attributes)
    {
        foreach ($this->nullable as $field) {
            if (!isset($attributes[$field])) {
                $attributes[$field] = null;
            }
        }

        return parent::fill($attributes);
    }
}

