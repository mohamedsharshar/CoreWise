<?php

namespace Database\Factories;

use App\Models\DocumentFolder;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class DocumentFolderFactory extends Factory
{
    protected $model = DocumentFolder::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'created_by' => User::factory(),
            'name' => fake()->word(),
            'description' => fake()->sentence(),
            'color' => fake()->hexColor(),
            'is_system' => false,
        ];
    }
}
