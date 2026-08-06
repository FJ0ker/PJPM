<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrganizationPerson extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'position',
        'image',
        'tier',
        'sort_order',
    ];
}