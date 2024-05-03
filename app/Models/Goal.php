<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Goal extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_reg_number', 
        'proficiency', 
        'objectives', 
        'studytime', 
        'preferredtime', 
        'datestarted'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_reg_number', 'registration_number');
    }
}
