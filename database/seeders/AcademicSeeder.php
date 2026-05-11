<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\StudentLevel;
use Illuminate\Database\Seeder;

class AcademicSeeder extends Seeder
{
    public function run(): void
    {
        $year = AcademicYear::query()->updateOrCreate(
            ['name' => '2024/2025'],
            [
                'start_date' => '2024-09-01',
                'end_date' => '2025-07-31',
                'is_current' => true,
            ]
        );

        $year->semesters()->updateOrCreate(
            ['name' => 'First Semester'],
            [
                'start_date' => '2024-09-01',
                'end_date' => '2025-01-31',
                'is_current' => true,
            ]
        );

        $year->semesters()->updateOrCreate(
            ['name' => 'Second Semester'],
            [
                'start_date' => '2025-02-01',
                'end_date' => '2025-07-31',
                'is_current' => false,
            ]
        );

        $levels = [
            ['name' => 'Level 100', 'slug' => 'level-100', 'sort_order' => 1],
            ['name' => 'Level 200', 'slug' => 'level-200', 'sort_order' => 2],
            ['name' => 'Level 300', 'slug' => 'level-300', 'sort_order' => 3],
            ['name' => 'Level 400', 'slug' => 'level-400', 'sort_order' => 4],
        ];

        foreach ($levels as $level) {
            StudentLevel::query()->updateOrCreate(['slug' => $level['slug']], $level);
        }
    }
}
