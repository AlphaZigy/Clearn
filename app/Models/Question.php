<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    use HasFactory;

     protected $fillable = [
        'tutorial_key', 
        'question_text', 
        'first_answer', 
        'second_answer', 
        'third_answer', 
        'fourth_answer', 
        'correct_answer'
    ];
}
