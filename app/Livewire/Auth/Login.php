<?php

namespace App\Livewire\Auth;

use App\Models\LoginOtp;
use App\Models\User;
use App\Services\MailService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\Locked;
use Livewire\Component;

class Login extends Component
{
    public string $login = '';

    public string $password = '';

    public bool $remember = false;

    public string $otp = '';

    public string $step = 'credentials';

    #[Locked]
    public ?int $pendingUserId = null;

    public function authenticate(): void
    {
        $this->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $field = filter_var($this->login, FILTER_VALIDATE_EMAIL) ? 'email' : (
            preg_match('/^STU-/', $this->login) ? 'student_number' : 'phone'
        );

        $credentials = [
            $field => $this->login,
            'password' => $this->password,
        ];

        if (! Auth::validate($credentials)) {
            $this->addError('login', 'The provided credentials are incorrect.');

            return;
        }

        $user = User::query()->where($field, $this->login)->first();

        if ($user->registration_status === 'pending') {
            $this->addError('login', 'Your registration is pending administrator approval.');

            return;
        }

        if ($user->registration_status === 'rejected') {
            $this->addError('login', 'Your registration has been rejected. Please contact the administrator.');

            return;
        }

        if (! $user->is_active) {
            $this->addError('login', 'Your account has been deactivated.');

            return;
        }

        if ($user->must_reset_password) {
            Auth::login($user, $this->remember);
            session()->regenerate();
            $this->redirect(route('password.force-reset'), navigate: false);

            return;
        }

        if ($user->isAdmin()) {
            $this->completeLogin($user);

            return;
        }

        $this->issueOtp($user);

        $this->pendingUserId = $user->id;
        $this->step = 'otp';
        $this->otp = '';

        session()->flash('success', 'A verification code has been sent to your email.');
    }

    private function completeLogin(User $user): void
    {
        Auth::login($user, $this->remember);
        session()->regenerate();

        if ($user->isAdmin()) {
            $this->redirect(route('admin.dashboard'), navigate: false);
        } elseif ($user->isInstructor()) {
            $this->redirect(route('instructor.dashboard'), navigate: false);
        } else {
            $this->redirect(route('student.dashboard'), navigate: false);
        }
    }

    public function verifyOtp(): void
    {
        $this->validate([
            'otp' => ['required', 'string', 'size:6'],
        ]);

        if (! $this->pendingUserId) {
            $this->step = 'credentials';

            return;
        }

        $user = User::query()->find($this->pendingUserId);
        if (! $user) {
            $this->resetState();
            $this->addError('login', 'Session expired. Please sign in again.');

            return;
        }

        $record = LoginOtp::query()
            ->where('user_id', $user->id)
            ->whereNull('consumed_at')
            ->latest()
            ->first();

        if (! $record || $record->isExpired()) {
            $this->addError('otp', 'Verification code has expired. Please request a new one.');

            return;
        }

        if ($record->attempts >= 5) {
            $this->addError('otp', 'Too many invalid attempts. Please request a new code.');

            return;
        }

        if (! Hash::check($this->otp, $record->code_hash)) {
            $record->increment('attempts');
            $this->addError('otp', 'Invalid verification code.');

            return;
        }

        $record->update(['consumed_at' => now()]);

        $this->completeLogin($user);
    }

    public function resendOtp(): void
    {
        if (! $this->pendingUserId) {
            return;
        }

        $user = User::query()->find($this->pendingUserId);
        if (! $user) {
            return;
        }

        $this->issueOtp($user);
        session()->flash('success', 'A new verification code has been sent.');
    }

    public function backToCredentials(): void
    {
        $this->resetState();
    }

    private function issueOtp(User $user): void
    {
        LoginOtp::query()
            ->where('user_id', $user->id)
            ->whereNull('consumed_at')
            ->update(['consumed_at' => now()]);

        $code = (string) random_int(100000, 999999);
        $minutes = (int) config('services.auth.otp_minutes', 10);

        LoginOtp::query()->create([
            'user_id' => $user->id,
            'code_hash' => Hash::make($code),
            'expires_at' => now()->addMinutes($minutes),
            'ip_address' => request()->ip(),
        ]);

        // TODO: remove once a verified Resend domain is configured.
        Log::debug('[OTP DEBUG] Login OTP issued', [
            'user_id' => $user->id,
            'email' => $user->email,
            'name' => $user->name,
            'otp' => $code,
            'expires_in_minutes' => $minutes,
        ]);

        app(MailService::class)->sendLoginOtp(
            $user->email,
            $user->name,
            $code,
            $minutes,
            $user->phone // Pass the phone number to the method
        );
    }

    private function resetState(): void
    {
        $this->step = 'credentials';
        $this->pendingUserId = null;
        $this->otp = '';
        $this->password = '';
    }

    public function render(): View
    {
        return view('livewire.auth.login')
            ->layout('components.layouts.guest');
    }
}
