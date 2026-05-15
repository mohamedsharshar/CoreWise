<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $guardName = 'web';

        // Create Permissions
        $permissions = [
            // Admin Permissions
            'access-admin-dashboard',
            'manage-payroll',
            'manage-attendance',
            'approve-leaves',
            'manage-tasks',
            'manage-roles',
            'manage-permissions',
            'access-all-features',

            // HR Permissions
            'access-hr-dashboard',
            'manage-candidates',
            'manage-employees',
            'view-all-attendance',
            'view-reports',
            'manage-onboarding',
            'manage-disciplinary',

            // Employee Permissions
            'view-own-profile',
            'edit-own-profile',
            'view-own-attendance',
            'request-leave',
            'view-own-documents',
            'upload-documents',
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission, $guardName);
        }

        // Create Roles and Assign Permissions

        // Employee Role
        $employeeRole = Role::findOrCreate('employee', $guardName);
        $employeePermissions = Permission::whereIn('name', [
            'view-own-profile',
            'edit-own-profile',
            'view-own-attendance',
            'request-leave',
            'view-own-documents',
            'upload-documents',
        ])->where('guard_name', $guardName)->get();
        $employeeRole->syncPermissions($employeePermissions);

        // HR Role
        $hrRole = Role::findOrCreate('hr', $guardName);
        $hrPermissions = Permission::whereIn('name', [
            'access-hr-dashboard',
            'manage-candidates',
            'manage-employees',
            'view-all-attendance',
            'view-reports',
            'view-own-profile',
            'edit-own-profile',
            'view-own-attendance',
            'request-leave',
            'view-own-documents',
            'upload-documents',
        ])->where('guard_name', $guardName)->get();
        $hrRole->syncPermissions($hrPermissions);

        // Admin Role
        $adminRole = Role::findOrCreate('admin', $guardName);
        $adminPermissions = Permission::whereIn('name', [
            'access-admin-dashboard',
            'manage-payroll',
            'manage-attendance',
            'approve-leaves',
            'manage-tasks',
            'manage-roles',
            'manage-permissions',
            'view-reports',
            'view-own-profile',
            'edit-own-profile',
            'view-own-documents',
            'upload-documents',
        ])->where('guard_name', $guardName)->get();
        $adminRole->syncPermissions($adminPermissions);

        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $this->command->info('Roles and Permissions created successfully!');
    }
}
