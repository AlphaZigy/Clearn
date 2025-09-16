<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InformationSeekingProgress extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'tutorial_key',
        'progress',
    ];
}
