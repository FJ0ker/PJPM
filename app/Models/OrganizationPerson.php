<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrganizationPerson extends Model
{
    protected $fillable = [
        'name',
        'position',
        'photo',
        'parent_id',
        'order',
        'is_active'
    ];

    public function parent()
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(self::class, 'parent_id')
            ->where('is_active', true)
            ->orderBy('order');
    }
}

