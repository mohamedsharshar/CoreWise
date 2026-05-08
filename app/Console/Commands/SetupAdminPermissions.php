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
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $this->info('Setting up admin permissions...');

        $adminPermissions = [
            'access-admin-dashboard' => 'Access admin dashboard',
            'manage-payroll' => 'Manage payroll',
            'manage-attendance' => 'Manage attendance',
            'approve-leaves' => 'Approve leave requests',
            'manage-tasks' => 'Manage tasks',
        ];

        foreach ($adminPermissions as $name => $description) {
            Permission::firstOrCreate(['name' => $name]);
            $this->info("Permission created/found: {$name}");
        }

        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $this->info('Admin role created/found');

        $adminRole->syncPermissions(Permission::whereIn('name', [
            'access-admin-dashboard',
            'manage-payroll',
            'manage-attendance',
            'approve-leaves',
            'manage-tasks',
            'view-reports',
            'view-own-profile',
            'edit-own-profile',
            'view-own-documents',
            'upload-documents',
        ])->get());
        $this->info('Admin permissions assigned without HR-only permissions');

        $hrRole = Role::where('name', 'hr')->first();
        if ($hrRole) {
            $hrPermissions = $hrRole->permissions->pluck('name')->toArray();

            $hrPermissions = array_diff($hrPermissions, [
                'manage-payroll',
                'manage-attendance',
                'approve-leaves',
                'manage-tasks',
            ]);

            $hrRole->syncPermissions($hrPermissions);
            $this->info('Removed admin-only permissions from HR role');
        }

        $this->info('');
        $this->info('Admin permissions setup completed successfully.');
        $this->info('Admin role now has exclusive access to:');
        $this->info('  - Payroll Management');
        $this->info('  - Attendance Management');
        $this->info('  - Leave Approvals');
        $this->info('  - Task Management');

        return 0;
    }
}
