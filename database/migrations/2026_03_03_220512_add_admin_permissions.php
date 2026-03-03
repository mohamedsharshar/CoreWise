<?php

use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create new admin permissions
        $adminPermissions = [
            'access-admin-dashboard',
            'manage-payroll',
            'manage-attendance',
        ];

        foreach ($adminPermissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Get or create admin role
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        
        // Give admin all permissions
        $adminRole->syncPermissions(Permission::all());

        // Remove payroll and attendance management from HR role
        $hrRole = Role::where('name', 'hr')->first();
        if ($hrRole) {
            $hrRole->revokePermissionTo(['manage-payroll', 'manage-attendance']);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove admin permissions
        Permission::whereIn('name', [
            'access-admin-dashboard',
            'manage-payroll',
            'manage-attendance',
        ])->delete();

        // Give back payroll and attendance to HR
        $hrRole = Role::where('name', 'hr')->first();
        if ($hrRole) {
            $payrollPerm = Permission::firstOrCreate(['name' => 'manage-payroll']);
            $attendancePerm = Permission::firstOrCreate(['name' => 'manage-attendance']);
            $hrRole->givePermissionTo([$payrollPerm, $attendancePerm]);
        }
    }
};
