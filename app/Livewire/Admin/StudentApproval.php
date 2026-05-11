<?php

namespace App\Livewire\Admin;

use App\Models\User;
use App\Services\MailService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithPagination;

class StudentApproval extends Component
{
    use WithPagination;

    public string $search = '';

    public string $statusFilter = 'pending';

    /** @var list<int> */
    public array $selected = [];

    public bool $selectAll = false;

    /** @var list<array{id: int, name: string, email: string, password: string}> */
    public array $approvedCredentials = [];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingStatusFilter(): void
    {
        $this->resetPage();
        $this->selected = [];
        $this->selectAll = false;
    }

    public function updatedSelectAll(bool $value): void
    {
        if ($value) {
            $this->selected = $this->getPendingStudentIds();
        } else {
            $this->selected = [];
        }
    }

    public function approve(int $id): void
    {
        $mailer = app(MailService::class);
        $user = User::query()->findOrFail($id);
        $password = $this->generatePassword();

        $user->update([
            'password' => bcrypt($password),
            'is_active' => true,
            'registration_status' => 'approved',
            'must_reset_password' => true,
        ]);

        $mailer->sendDefaultPassword($user->email, $user->name, $password, route('login'));
        
        // Send SMS if user has a phone number
        if ($user->phone) {
            $mailer->sendDefaultPasswordSms($user->name, $password, $user->phone);
        }

        $this->approvedCredentials = [[
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'password' => $password,
        ]];

        session()->flash('success', $user->name.' has been approved and credentials sent.');
    }

    public function reject(int $id): void
    {
        $user = User::query()->findOrFail($id);

        $user->update([
            'registration_status' => 'rejected',
            'is_active' => false,
        ]);

        session()->flash('success', $user->name.' has been rejected.');
    }

    public function bulkApprove(): void
    {
        $mailer = app(MailService::class);
        $users = User::query()->whereIn('id', $this->selected)
            ->where('registration_status', 'pending')
            ->get();

        if ($users->isEmpty()) {
            return;
        }

        $credentials = [];
        $loginUrl = route('login');

        foreach ($users as $user) {
            $password = $this->generatePassword();

            $user->update([
                'password' => bcrypt($password),
                'is_active' => true,
                'registration_status' => 'approved',
                'must_reset_password' => true,
            ]);

            $mailer->sendDefaultPassword($user->email, $user->name, $password, $loginUrl);
            
            // Send SMS if user has a phone number
            if ($user->phone) {
                $mailer->sendDefaultPasswordSms($user->name, $password, $user->phone);
            }

            $credentials[] = [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'password' => $password,
            ];
        }

        $this->approvedCredentials = $credentials;
        $count = count($credentials);
        $this->selected = [];
        $this->selectAll = false;

        session()->flash('success', $count.' student(s) approved and credentials sent.');
    }

    public function bulkReject(): void
    {
        $count = User::query()->whereIn('id', $this->selected)
            ->where('registration_status', 'pending')
            ->update([
                'registration_status' => 'rejected',
                'is_active' => false,
            ]);

        $this->selected = [];
        $this->selectAll = false;

        session()->flash('success', $count.' student(s) rejected.');
    }

    public function render(): View
    {
        $students = User::query()
            ->whereHas('roles', fn ($q) => $q->where('slug', 'student'))
            ->when($this->search, fn ($q) => $q->where(function ($q) {
                $q->where('first_name', 'like', "%{$this->search}%")
                    ->orWhere('last_name', 'like', "%{$this->search}%")
                    ->orWhere('email', 'like', "%{$this->search}%");
            }))
            ->when($this->statusFilter, fn ($q) => $q->where('registration_status', $this->statusFilter))
            ->latest()
            ->paginate(20);

        $pendingCount = User::query()
            ->whereHas('roles', fn ($q) => $q->where('slug', 'student'))
            ->where('registration_status', 'pending')
            ->count();

        return view('livewire.admin.student-approval', [
            'students' => $students,
            'pendingCount' => $pendingCount,
        ]);
    }

    public function dismissCredentials(): void
    {
        $this->approvedCredentials = [];
    }

    private function generatePassword(): string
    {
        return Str::upper(Str::random(3)).rand(100, 999).Str::random(2);
    }

    /** @return array<int, int> */
    private function getPendingStudentIds(): array
    {
        return User::query()
            ->whereHas('roles', fn ($q) => $q->where('slug', 'student'))
            ->where('registration_status', 'pending')
            ->when($this->search, fn ($q) => $q->where(function ($q) {
                $q->where('first_name', 'like', "%{$this->search}%")
                    ->orWhere('last_name', 'like', "%{$this->search}%")
                    ->orWhere('email', 'like', "%{$this->search}%");
            }))
            ->pluck('id')
            ->all();
    }
}