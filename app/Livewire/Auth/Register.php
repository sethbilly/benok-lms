<?php

namespace App\Livewire\Auth;

use App\Models\Role;
use App\Models\User;
use Livewire\Component;

class Register extends Component
{
    public string $first_name = '';

    public string $last_name = '';

    public string $email = '';

    public string $phone = '';

    public bool $submitted = false;

    public function register(): void
    {
        $this->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'phone' => ['nullable', 'string', 'max:20'],
        ]);

        $user = User::query()->create([
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'email' => $this->email,
            'phone' => $this->phone ?: null,
            'password' => bcrypt('temporary-placeholder'),
            'is_active' => false,
            'registration_status' => 'pending',
        ]);

        $studentRole = Role::query()->where('slug', 'student')->first();
        if ($studentRole) {
            $user->roles()->attach($studentRole);
        }

        $this->submitted = true;
    }

    public function render(): \Illuminate\Contracts\View\View
    {
        return view('livewire.auth.register')
            ->layout('components.layouts.guest');
    }
}
