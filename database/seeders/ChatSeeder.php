<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\ChatMessage;
use App\Models\ContactMessage;
use Carbon\Carbon;

class ChatSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Creating chat messages and contact messages...');
        $faker = \Faker\Factory::create('ar_SA');
        
        $users = User::all();
        if ($users->count() < 2) return;

        $admin = User::role('admin')->first();
        $adminId = $admin ? $admin->id : 1;

        // Generate conversations between employees and admin
        foreach ($users as $user) {
            if ($user->id === $adminId) continue;

            // Generate 5-15 messages per conversation
            $messageCount = rand(5, 15);
            $conversationStart = Carbon::now()->subDays(rand(1, 30));

            for ($i = 0; $i < $messageCount; $i++) {
                $isFromAdmin = rand(0, 1);
                
                ChatMessage::create([
                    'user_id' => $isFromAdmin ? $adminId : $user->id,
                    'receiver_id' => $isFromAdmin ? $user->id : $adminId,
                    'message' => $faker->realText(50),
                    'is_read' => true,
                    'read_at' => $conversationStart->copy()->addMinutes(rand(1, 60)),
                    'created_at' => $conversationStart->addMinutes(rand(5, 120)),
                ]);
            }

            // Create some unread messages at the end
            if (rand(0, 1)) {
                ChatMessage::create([
                    'user_id' => $user->id,
                    'receiver_id' => $adminId,
                    'message' => 'عندي استفسار بخصوص الراتب الأخير.',
                    'is_read' => false,
                    'read_at' => null,
                    'created_at' => Carbon::now()->subMinutes(rand(5, 60)),
                ]);
            }
        }

        // Generate contact messages (from outside/website)
        for ($i = 0; $i < 10; $i++) {
            ContactMessage::create([
                'name' => $faker->name,
                'email' => $faker->email,
                'subject' => $faker->sentence(),
                'message' => $faker->paragraph(),
                'created_at' => Carbon::now()->subDays(rand(1, 30)),
            ]);
        }
    }
}
