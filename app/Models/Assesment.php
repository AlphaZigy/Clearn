<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Assesment extends Model
{
    use HasFactory;

    protected $table = 'assesments';
    
    protected $fillable = [
        'id', 
        'tutorial_keyassesment_title', 
        'tutorial_keyassesment_description', 
        'tutorial_keyassesment_time', 
        'tutorial_keyassesment_range', 
        'tutorial_keyassesment_start', 
        'created_at, updated_at'
    ];
}
