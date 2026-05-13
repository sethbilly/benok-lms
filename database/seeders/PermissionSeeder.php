<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    /**
     * Module-specific permissions with their display labels.
     *
     * Keys are module groups, values are arrays of action => label.
     *
     * @var array<string, array<string, string>>
     */
    private array $permissions = [
        'dashboard' => [
            'view' => 'View Dashboard',
        ],
        'users' => [
            'view' => 'View Users',
            'add' => 'Add User',
            'edit' => 'Edit User',
            'deactivate' => 'Deactivate User',
            'bulk_upload' => 'Bulk Upload Users',
        ],
        'student_approvals' => [
            'view' => 'View Student Approvals',
            'approve' => 'Approve Student',
            'reject' => 'Reject Student',
            'bulk_approve' => 'Bulk Approve Students',
            'bulk_reject' => 'Bulk Reject Students',
        ],
        'students' => [
            'view' => 'View Students',
            'add' => 'Add Student',
            'edit' => 'Edit Student',
            'bulk_upload' => 'Bulk Upload Students',
            'deactivate' => 'Deactivate Student',
        ],
        'pathways' => [
            'add' => 'Add Pathway',
            'edit' => 'Edit Pathway',
            'delete' => 'Delete Pathway',
        ],
        'courses' => [
            'view' => 'View Courses',
            'add' => 'Add Course',
            'edit' => 'Edit Course',
            'delete' => 'Delete Course',
        ],
        'enrollments' => [
            'view' => 'View Enrollments',
            'approve' => 'Approve Enrollment',
            'reject' => 'Reject Enrollment',
            'bulk_approve' => 'Bulk Approve Enrollments',
            'bulk_reject' => 'Bulk Reject Enrollments',
        ],
        'materials' => [
            'view' => 'View Materials',
            'upload' => 'Upload Material',
        ],
        'roles' => [
            'add' => 'Add Role',
            'edit' => 'Edit Role',
            'delete' => 'Delete Role',
            'configure_permissions' => 'Configure Permissions',
        ],
    ];

    public function run(): void
    {
        foreach ($this->permissions as $group => $actions) {
            foreach ($actions as $action => $label) {
                $slug = $group.'.'.$action;

                Permission::query()->updateOrCreate(
                    ['slug' => $slug],
                    [
                        'name' => $label,
                        'group' => $group,
                        'description' => "Allows the user to {$label}.",
                    ]
                );
            }
        }
    }
}
