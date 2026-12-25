<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BirthdayFriend extends Model
{
    protected $fillable = [
        'name',
        'description',
        'image_path',
        'rank',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'rank' => 'integer',
            'is_active' => 'boolean',
        ];
    }
}
