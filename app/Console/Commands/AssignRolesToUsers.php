<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class AssignRolesToUsers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'users:assign-roles';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Assign roles to existing users based on their role column';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Assigning roles to users...');

        User::chunk(100, function ($users) {
            foreach ($users as $user) {
                // Remove all existing roles first
                $user->syncRoles([]);

                // Assign role based on role column
                if ($user->role === 'admin') {
                    $user->assignRole('admin');
                    $this->info("Assigned 'admin' role to {$user->name}");
                } elseif ($user->role === 'hr') {
                    $user->assignRole('hr');
                    $this->info("Assigned 'hr' role to {$user->name}");
                } else {
                    $user->assignRole('employee');
                    $this->info("Assigned 'employee' role to {$user->name}");
                }
            }
        });

        $this->info('Done! All users have been assigned roles.');
    }
}
