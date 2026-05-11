<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['name' => 'Administrator', 'slug' => 'administrator', 'description' => 'Full system access and management'],
            ['name' => 'Instructor', 'slug' => 'instructor', 'description' => 'Course teaching and content management'],
            ['name' => 'Student', 'slug' => 'student', 'description' => 'Course enrollment and learning'],
            ['name' => 'Examiner', 'slug' => 'examiner', 'description' => 'Examination and assessment management'],
        ];

        foreach ($roles as $role) {
            Role::query()->updateOrCreate(['slug' => $role['slug']], $role);
        }
    }
}
