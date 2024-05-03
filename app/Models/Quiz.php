<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    use HasFactory;

    protected $table = 'questions';

     protected $fillable = [
        'qtn',
        'qtn_answer1', 
        'qtn_answer2', 
        'qtn_answer3', 
        'qtn_answer4', 
        'qtn_correct_answer', 
        'qtn_order', 
     ];
}
