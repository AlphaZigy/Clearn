<?php

namespace App\Models;

use App\Charts\SelfEvaluation;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Progress extends Model
{
    use HasFactory;

    protected $table = 'progress';

     protected $fillable = [
        'registration_number',
        'quiz_progress', 
        'video_progress', 
        'notes_progress', 
        'info_seeking_progress', 
     ];
}
