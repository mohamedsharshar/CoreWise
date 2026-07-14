<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class AddReportsPermission extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'permission:add-reports';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Add view-reports permission to HR and Admin roles';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Adding view-reports permission...');

        // Create permission if not exists
        $permission = Permission::firstOrCreate(['name' => 'view-reports']);
        $this->info('Permission created/found: view-reports');

        // Assign to HR role
        $hrRole = Role::findByName('hr');
        if (! $hrRole->hasPermissionTo('view-reports', 'web')) {
            $hrRole->givePermissionTo('view-reports');
            $this->info('Permission assigned to HR role');
        } else {
            $this->info('HR role already has this permission');
        }

        // Assign to Admin role
        $adminRole = Role::findByName('admin');
        if (! $adminRole->hasPermissionTo('view-reports', 'web')) {
            $adminRole->givePermissionTo('view-reports');
            $this->info('Permission assigned to Admin role');
        } else {
            $this->info('Admin role already has this permission');
        }

        $this->info('Done!');
    }
}
