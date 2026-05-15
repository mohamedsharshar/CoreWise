<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Spatie\Permission\Models\Role;

class AssignAdminRole extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin:assign {email : The email of the user}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Assign admin role to a user by email';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');

        // Find user by email
        $user = User::where('email', $email)->first();

        if (! $user) {
            $this->error("User with email '{$email}' not found!");

            return 1;
        }

        // Get or create admin role
        $adminRole = Role::firstOrCreate(['name' => 'admin']);

        // Assign admin role to user
        $user->syncRoles(['admin']);

        $this->info("✓ Admin role assigned to user: {$user->name} ({$user->email})");
        $this->info('');
        $this->info('User now has access to:');
        $this->info('  - Admin Dashboard');
        $this->info('  - Payroll Management');
        $this->info('  - Attendance Management');
        $this->info('  - All other admin features');

        return 0;
    }
}
