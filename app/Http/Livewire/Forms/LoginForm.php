<?php

namespace App\Http\Livewire\Forms;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Route;
use App\Models\User; // make sure you have the default User model

class LoginForm extends Component
{
    public string $email = '';
    public string $password = '';
    public bool $remember = false;

    protected function rules(): array
    {
        return [
            'email' => ['required', 'email', function ($attr, $value, $fail) {
                // Normalize case and whitespace before checking domain
                $val = Str::lower(trim($value));
                if (! Str::endsWith($val, ['@gamil.com', '@gmail.com'])) {
                    $fail('Only @gamil.com or @gmail.com emails are allowed for this demo login.');
                }
            }],
            // require a non-empty password
            'password' => 'required|string|min:1',
        ];
    }

    public function authenticate()
    {
        // validate input
        $this->validate();

        // normalize email for lookup and creation (case-insensitive)
        $email = Str::lower(trim($this->email));
        $this->email = $email;

        // Find existing user by email
        $user = User::where('email', $email)->first();

        if (! $user) {
            // Create a simple user for the demo/capstone
            $user = User::create([
                'name' => explode('@', $email)[0] ?: 'Demo User',
                'email' => $email,
                // store a hashed random password so it follows Laravel's expectations
                'password' => Hash::make($this->password ?: Str::random(12)),
            ]);
        }

        // Log the user in (no password check for capstone demo)
        Auth::login($user, $this->remember);

        // Regenerate session
        session()->regenerate();

        // If email ends with @gamil.com (or @gmail.com) and a password was provided, send to SA admin (only if route exists)
        if (Str::endsWith($email, ['@gamil.com', '@gmail.com']) && ! empty($this->password) && Route::has('sa.admin')) {
            return redirect()->route('sa.admin');
        }

        // Default redirect to dashboard
        return redirect()->route('dashboard');
    }

    public function render()
    {
        return view('livewire.forms.login-form'); // Blade will extend layouts.app
    }
}
