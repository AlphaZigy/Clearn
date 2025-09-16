<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TimeSpent extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 
        'date', 
        'time_spent'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
