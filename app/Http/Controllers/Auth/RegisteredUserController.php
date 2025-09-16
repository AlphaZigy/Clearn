<?php

namespace App\Http\Controllers\Auth;

use App\Models\Goal;
use App\Models\User;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Auth\Access\Gate;
use Illuminate\Validation\Rules;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\RedirectResponse;
use Illuminate\Auth\Events\Registered;
use App\Providers\RouteServiceProvider;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        function generate_reg_number() {
            $prefix = 'P' . '22';
            $suffix = str_pad(mt_rand(1, 99999), 4, '0', STR_PAD_LEFT);
            $letter = chr(rand(65, 90));

            $reg_number = $prefix . $suffix . $letter;
            return $reg_number;
        }

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'gender' => 'required',
            'role' => 'required',
            'email' => ['required', 'string', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);


        $user = User::create([
            'registration_number' => generate_reg_number(),
            'name' => $request->name,
            'gender' => $request->gender,
            'role' => $request->role,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

       
        
         event(new Registered($user));

         

        Auth::login($user);

        $user_reg_numbers = Goal::get()->pluck('user_reg_number');

        if ($user->role == 'student') {
            if ($user_reg_numbers->contains($user->registration_number)) {
                return redirect('/dashboard');
            } else {
                return redirect(route('srl.indroduction'));
            }

        } elseif ($user->role == 'lecturer') {
            return redirect('lecturerDashboard');
        } else {
            return redirect('/welocome');
        }
    }
}
