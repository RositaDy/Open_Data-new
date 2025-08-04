<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CkanOrganization extends Model
{
    use HasFactory;

    protected $table        = 'ckan_organizations';
    protected $primaryKey   = 'id';
}
