<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ForceResetPassword extends Component
{
    public string $password = '';

    public string $password_confirmation = '';

    public function resetPassword(): void
    {
        $this->validate([
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                'regex:/[A-Z]/',
                'regex:/[0-9]/',
                'regex:/[a-z]/',
            ],
        ], [
            'password.min' => 'Password must be at least 8 characters long.',
            'password.regex' => 'Password must contain at least one uppercase letter, one lowercase letter, and one number.',
        ]);

        $user = Auth::user();
        $user->password = $this->password;
        $user->must_reset_password = false;
        $user->save();

        $user->refresh();

        session()->flash('success', 'Password updated successfully.');

        if ($user->isAdmin()) {
            $this->redirect(route('admin.dashboard'), navigate: false);
        } elseif ($user->isInstructor()) {
            $this->redirect(route('instructor.dashboard'), navigate: false);
        } else {
            $this->redirect(route('student.dashboard'), navigate: false);
        }
    }

    public function render(): \Illuminate\Contracts\View\View
    {
        return view('livewire.auth.force-reset-password')
            ->layout('components.layouts.guest');
    }
}
