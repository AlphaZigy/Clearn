<?php

namespace App\Providers;

// use Illuminate\Support\Facades\Gate;

use App\Models\Goal;
use Illuminate\Foundation\Auth\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

         $this->registerPolicies();

       Gate::define('access-student-content', function (User $user) {
            return $user->role === 'student';
        });

        // Gate::define('access-dashboard', function (User $user) {
        //     $user_reg_numbers = Goal::get()->pluck('user_reg_number');

        //     return $user_reg_numbers->contains($user->registration_number);
        // });


        Gate::define('access-lecturer-content', function (User $user) {
            return $user->role === 'lecturer';
        });


    }
}
