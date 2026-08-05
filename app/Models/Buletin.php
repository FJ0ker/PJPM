<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buletin extends Model
{
    protected $table = 'buletins';

    protected $fillable = [
        'name',
        'image',
        'link',
    ];

    const CREATED_AT = 'date_created';
    const UPDATED_AT = 'date_updated';
}