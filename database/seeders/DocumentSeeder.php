<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Document;
use App\Models\DocumentFolder;
use App\Models\EmployeeDocument;
use App\Models\EmployeeDocumentAccess;
use Carbon\Carbon;

class DocumentSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Creating documents and employee documents...');
        $faker = \Faker\Factory::create('ar_SA');
        
        $users = User::all();
        if ($users->isEmpty()) return;

        $admin = User::role('admin')->first();
        $adminId = $admin ? $admin->id : 1;
        $folders = DocumentFolder::all();

        // 1. Company Documents (owned by admin usually)
        if ($folders->isNotEmpty()) {
            for ($i = 0; $i < 20; $i++) {
                Document::create([
                    'user_id' => $adminId,
                    'folder_id' => $folders->random()->id,
                    'name' => $faker->catchPhrase . '.pdf',
                    'file_path' => 'documents/dummy_' . strtolower(\Illuminate\Support\Str::random(6)) . '.pdf',
                    'file_type' => 'pdf',
                    'mime_type' => 'application/pdf',
                    'file_size' => rand(100, 5000),
                    'description' => $faker->sentence(),
                ]);
            }
        }

        // 2. Employee Documents (ID, Contract, etc.)
        $docTypes = ['contract', 'id_card', 'passport', 'certificate', 'resume'];
        
        foreach ($users as $user) {
            if ($user->hasRole('admin')) continue;

            for ($i = 0; $i < rand(2, 4); $i++) {
                $docType = $faker->randomElement($docTypes);
                
                $empDoc = EmployeeDocument::create([
                    'employee_id' => $user->id,
                    'title' => ucfirst(str_replace('_', ' ', $docType)),
                    'document_type' => $docType,
                    'description' => $faker->sentence(),
                    'file_path' => 'employee_documents/' . $user->id . '/' . $docType . '_' . strtolower(\Illuminate\Support\Str::random(6)) . '.pdf',
                    'file_name' => $docType . '.pdf',
                    'file_type' => 'pdf',
                    'file_size' => rand(100, 2000),
                    'status' => $faker->randomElement(['pending', 'approved', 'rejected', 'expired']),
                    'issue_date' => Carbon::now()->subMonths(rand(12, 48)),
                    'expiry_date' => Carbon::now()->addMonths(rand(-2, 24)),
                    'uploaded_by' => $user->id,
                    'reviewed_by' => $adminId,
                    'reviewed_at' => Carbon::now()->subDays(rand(1, 10)),
                ]);

                // Give HR or Admin access
                EmployeeDocumentAccess::create([
                    'document_id' => $empDoc->id,
                    'user_id' => $adminId,
                    'permission' => 'edit',
                    'granted_by' => $user->id,
                ]);
            }
        }
    }
}
