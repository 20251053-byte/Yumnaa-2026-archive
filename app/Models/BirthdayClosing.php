<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BirthdayClosing extends Model
{
    protected $fillable = [
        'title',
        'message',
        'signature',
        'footer',
        'image_path',
    ];
}
