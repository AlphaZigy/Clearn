<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tutorial extends Model
{
    use HasFactory;

     protected $fillable = [
        'tutorial_key', 
        'lecturer_id',
    ];
}
