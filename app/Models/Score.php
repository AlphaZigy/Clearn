<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Score extends Model
{
    use HasFactory;

     protected $table = 'scores';

     protected $fillable = [
        'registration_number',
        'tutorial_key', 
        'score', 
        'percentage',
        'total_mark', 
     ];
}
