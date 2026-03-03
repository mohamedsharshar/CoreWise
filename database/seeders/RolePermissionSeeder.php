<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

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
            
            // Employee Permissions
            'view-own-profile',
            'edit-own-profile',
            'view-own-attendance',
            'request-leave',
            'view-own-documents',
            'upload-documents',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Create Roles and Assign Permissions
        
        // Employee Role
        $employeeRole = Role::create(['name' => 'employee']);
        $employeePermissions = Permission::whereIn('name', [
            'view-own-profile',
            'edit-own-profile',
            'view-own-attendance',
            'request-leave',
            'view-own-documents',
            'upload-documents',
        ])->get();
        $employeeRole->syncPermissions($employeePermissions);

        // HR Role
        $hrRole = Role::create(['name' => 'hr']);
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
        ])->get();
        $hrRole->syncPermissions($hrPermissions);

        // Admin Role (has all permissions)
        $adminRole = Role::create(['name' => 'admin']);
        $adminRole->syncPermissions(Permission::all());

        $this->command->info('Roles and Permissions created successfully!');
    }
}
