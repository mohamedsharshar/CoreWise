<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class SetupAdminPermissions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin:setup-permissions';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Setup admin permissions and move payroll/attendance from HR to Admin';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $this->info('Setting up admin permissions...');

        // Create new admin permissions
        $adminPermissions = [
            'access-admin-dashboard' => 'Access admin dashboard',
            'manage-payroll' => 'Manage payroll',
            'manage-attendance' => 'Manage attendance',
            'approve-leaves' => 'Approve leave requests',
            'manage-tasks' => 'Manage tasks',
        ];

        foreach ($adminPermissions as $name => $description) {
            $permission = Permission::firstOrCreate(['name' => $name]);
            $this->info("✓ Permission created/found: {$name}");
        }

        // Get or create admin role
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $this->info('✓ Admin role created/found');

        // Give admin all permissions
        $adminRole->syncPermissions(Permission::all());
        $this->info('✓ All permissions assigned to admin role');

        // Update HR role - remove payroll, attendance, leaves approval, and tasks management
        $hrRole = Role::where('name', 'hr')->first();
        if ($hrRole) {
            // Get current HR permissions
            $hrPermissions = $hrRole->permissions->pluck('name')->toArray();
            
            // Remove admin-only permissions
            $hrPermissions = array_diff($hrPermissions, [
                'manage-payroll', 
                'manage-attendance', 
                'approve-leaves',
                'manage-tasks'
            ]);
            
            // Sync updated permissions
            $hrRole->syncPermissions($hrPermissions);
            $this->info('✓ Removed admin-only permissions from HR role');
        }

        $this->info('');
        $this->info('Admin permissions setup completed successfully!');
        $this->info('Admin role now has exclusive access to:');
        $this->info('  - Payroll Management');
        $this->info('  - Attendance Management');
        $this->info('  - Leave Approvals');
        $this->info('  - Task Management');
        
        return 0;
    }
}
