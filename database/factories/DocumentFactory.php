<?php

namespace Database\Factories;

use App\Models\Document;
use App\Models\User;
use App\Models\DocumentFolder;
use Illuminate\Database\Eloquent\Factories\Factory;

class DocumentFactory extends Factory
{
    protected $model = Document::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'folder_id' => DocumentFolder::factory(),
            'uploaded_by' => User::factory(),
            'name' => fake()->sentence(3),
            'file_name' => fake()->word() . '.pdf',
            'file_path' => 'documents/' . fake()->uuid() . '.pdf',
            'file_type' => 'pdf',
            'file_size' => fake()->numberBetween(1024, 1048576),
            'mime_type' => 'application/pdf',
            'category' => fake()->randomElement(['cv', 'certificate', 'contract', 'id', 'passport', 'training', 'other']),
        ];
    }
}
