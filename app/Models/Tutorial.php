<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tutorial extends Model
{
    use HasFactory;

    protected $table = 'tutorials_definition';

    protected $fillable = [
        'tutorial_key', 
        'tutorial_definition', 
        'tutorial_description', 
        'tutorial_time', 
        'tutorial_document', 
        'tutorial_video'
    ];
}
