<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Goal;
use App\Models\Login;
use App\Models\TimeSpent;
use App\Models\Submission;
use Laravel\Sanctum\HasApiTokens;
use Cmgmyr\Messenger\Traits\Messagable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;


class User extends Authenticatable
{
   
    use HasApiTokens, HasFactory, Notifiable, Messagable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'registration_number',
        'role',
        'name',
        'gender',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function goals()
    {
        return $this->belongsTo(Goal::class, 'user_reg_number', 'registration_number');
    }

    public function logins()
    {
        return $this->hasMany(Login::class);
    }

    public function timeSpentRecords()
    {
        return $this->hasMany(TimeSpent::class);
    }

    // app/Models/User.php

    public function submissions()
    {
        return $this->hasMany(Submission::class, 'user_reg_number', 'registration_number');
    }

}
