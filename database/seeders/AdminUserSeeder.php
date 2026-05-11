<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@benoklms.com'],
            [
                'first_name' => 'System',
                'last_name' => 'Administrator',
                'password' => bcrypt('password'),
                'is_active' => true,
            ]
        );

        $adminRole = Role::query()->where('slug', 'administrator')->first();
        if ($adminRole && ! $admin->roles()->where('role_id', $adminRole->id)->exists()) {
            $admin->roles()->attach($adminRole);
        }

        $instructor = User::query()->updateOrCreate(
            ['email' => 'instructor@benoklms.com'],
            [
                'first_name' => 'Demo',
                'last_name' => 'Instructor',
                'password' => bcrypt('password'),
                'is_active' => true,
            ]
        );

        $instructorRole = Role::query()->where('slug', 'instructor')->first();
        if ($instructorRole && ! $instructor->roles()->where('role_id', $instructorRole->id)->exists()) {
            $instructor->roles()->attach($instructorRole);
        }

        $student = User::query()->updateOrCreate(
            ['email' => 'student@benoklms.com'],
            [
                'first_name' => 'Demo',
                'last_name' => 'Student',
                'student_number' => 'STU-2024-001',
                'password' => bcrypt('password'),
                'is_active' => true,
            ]
        );

        $studentRole = Role::query()->where('slug', 'student')->first();
        if ($studentRole && ! $student->roles()->where('role_id', $studentRole->id)->exists()) {
            $student->roles()->attach($studentRole);
        }
    }
}
