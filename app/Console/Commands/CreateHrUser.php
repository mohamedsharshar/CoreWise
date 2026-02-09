<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class CreateHrUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'user:make-hr {email?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create HR user or convert existing user to HR';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');

        if ($email) {
            // Convert existing user to HR
            $user = User::where('email', $email)->first();
            
            if (!$user) {
                $this->error("User with email {$email} not found!");
                return;
            }

            $user->update(['role' => 'hr']);
            $user->syncRoles(['hr']);
            
            $this->info("✅ User {$user->name} ({$user->email}) is now HR!");
            $this->info("You can login with:");
            $this->info("Email: {$user->email}");
            
        } else {
            // Create new HR user
            $this->info('Creating new HR user...');
            
            $name = $this->ask('Name', 'HR Manager');
            $email = $this->ask('Email', 'hr@hrgenie.com');
            $password = $this->secret('Password (leave empty for default: password)') ?: 'password';

            // Check if email exists
            if (User::where('email', $email)->exists()) {
                $this->error("User with email {$email} already exists!");
                $convert = $this->confirm('Do you want to convert this user to HR?', true);
                
                if ($convert) {
                    $user = User::where('email', $email)->first();
                    $user->update(['role' => 'hr']);
                    $user->syncRoles(['hr']);
                    
                    $this->info("✅ User {$user->name} is now HR!");
                    return;
                }
                return;
            }

            $user = User::create([
                'name' => $name,
                'email' => $email,
                'password' => Hash::make($password),
                'role' => 'hr',
            ]);

            $user->assignRole('hr');

            $this->info('✅ HR user created successfully!');
            $this->info('Login credentials:');
            $this->info("Email: {$email}");
            $this->info("Password: {$password}");
        }
    }
}
