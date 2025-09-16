<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Submission extends Model
{
    use HasFactory;

    protected $fillable = ['user_reg_number', 'code', 'status'];

    public function student()
    {
        return $this->belongsTo(User::class, 'user_reg_number', 'registration_number')
        ->where('role', 'student');
    }
}

