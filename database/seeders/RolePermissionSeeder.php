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

        // 1. Define Permissions Categorized
        $permissions = [
            // System Administration (Super Admin only)
            'manage-companies',
            'manage-subscriptions',
            'manage-system-settings',

            // Company Administration (Admin)
            'access-admin-dashboard',
            'manage-roles',
            'manage-permissions',
            'manage-departments',
            'manage-company-settings',
            
            // Employee Management
            'manage-employees',
            'view-employees',
            'view-team-employees',
            'manage-onboarding',
            'manage-disciplinary',
            
            // Time & Attendance
            'manage-attendance',
            'view-all-attendance',
            'view-team-attendance',
            'view-own-attendance',
            
            // Leaves
            'approve-all-leaves',
            'approve-team-leaves',
            'request-leave',
            
            // Payroll & Financials
            'manage-payroll',
            'view-reports',
            
            // Recruitment (ATS)
            'manage-jobs',
            'manage-candidates',
            
            // Tasks & Assets
            'manage-tasks',
            'manage-assets',
            
            // Documents
            'manage-all-documents',
            'view-own-documents',
            'upload-documents',

            // Profile
            'view-own-profile',
            'edit-own-profile',
        ];

        // Create Permissions
        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission, $guardName);
        }

        // 2. Define Roles & Assign Permissions

        // --- Super Admin Role (Platform Owner) ---
        $superAdminRole = Role::findOrCreate('super-admin', $guardName);
        // Super admin generally gets all permissions or bypasses them via Gate::before in AuthServiceProvider.
        // But let's explicitly give system level permissions
        $superAdminRole->syncPermissions(Permission::all());


        // --- Admin Role (Company Owner/Manager) ---
        $adminRole = Role::findOrCreate('admin', $guardName);
        $adminPermissions = Permission::whereNotIn('name', [
            'manage-companies',
            'manage-subscriptions',
            'manage-system-settings',
        ])->where('guard_name', $guardName)->get();
        $adminRole->syncPermissions($adminPermissions);


        // --- HR Role (Human Resources Manager) ---
        $hrRole = Role::findOrCreate('hr', $guardName);
        $hrPermissions = Permission::whereIn('name', [
            // Dashboards & Reports
            'access-admin-dashboard',
            'view-reports',
            // Core HR
            'manage-employees',
            'view-employees',
            'manage-departments',
            'manage-onboarding',
            'manage-disciplinary',
            // Time & Attendance
            'manage-attendance',
            'view-all-attendance',
            'approve-all-leaves',
            // Payroll
            'manage-payroll', // HR typically generates/manages payroll runs for admin approval
            // ATS
            'manage-jobs',
            'manage-candidates',
            // Misc
            'manage-tasks',
            'manage-assets',
            'manage-all-documents',
            // Personal
            'view-own-profile',
            'edit-own-profile',
            'view-own-attendance',
            'request-leave',
            'view-own-documents',
            'upload-documents',
        ])->where('guard_name', $guardName)->get();
        $hrRole->syncPermissions($hrPermissions);


        // --- Manager Role (Line Manager / Supervisor) ---
        $managerRole = Role::findOrCreate('manager', $guardName);
        $managerPermissions = Permission::whereIn('name', [
            'view-team-employees',
            'view-team-attendance',
            'approve-team-leaves',
            'manage-tasks',
            // Personal
            'view-own-profile',
            'edit-own-profile',
            'view-own-attendance',
            'request-leave',
            'view-own-documents',
            'upload-documents',
        ])->where('guard_name', $guardName)->get();
        $managerRole->syncPermissions($managerPermissions);


        // --- Employee Role (Standard User) ---
        $employeeRole = Role::findOrCreate('employee', $guardName);
        $employeePermissions = Permission::whereIn('name', [
            // Personal
            'view-own-profile',
            'edit-own-profile',
            'view-own-attendance',
            'request-leave',
            'view-own-documents',
            'upload-documents',
        ])->where('guard_name', $guardName)->get();
        $employeeRole->syncPermissions($employeePermissions);


        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $this->command->info('Roles and Permissions created and assigned successfully!');
    }
}
