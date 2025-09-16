<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tutorial_definition extends Model
{
    use HasFactory;

    // protected $table = 'tutorial_definitions';

    protected $fillable = [
        'tutorial_key', 
        'tutorial_definition', 
        'tutorial_description', 
        'tutorial_time', 
        'tutorial_document', 
        'tutorial_video'
    ];
}

