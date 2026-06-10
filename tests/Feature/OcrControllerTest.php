<?php

namespace Tests\Feature;

use App\Models\OcrHistory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OcrControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_ocr(): void
    {
        $response = $this->get('/dashboard/ocr');
        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_can_view_ocr_page(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/dashboard/ocr');
        $response->assertOk();
    }

    public function test_user_can_save_ocr_result(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson('/dashboard/ocr/save', [
            'file_name' => 'invoice.pdf',
            'file_type' => 'pdf',
            'extracted_text' => 'This is the extracted text from the invoice document.',
            'file_size' => 1024,
        ]);

        $response->assertOk()->assertJson(['success' => true]);
        $this->assertDatabaseHas('ocr_history', [
            'user_id' => $user->id,
            'file_name' => 'invoice.pdf',
        ]);
    }

    public function test_save_ocr_result_validates_required_fields(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson('/dashboard/ocr/save', []);
        $response->assertStatus(422);
    }

    public function test_save_ocr_result_validates_file_type(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson('/dashboard/ocr/save', [
            'file_name' => 'test.exe',
            'file_type' => 'exe',
            'extracted_text' => 'text',
        ]);

        dump('Environment: ' . app()->environment());
        dump('Running in console: ' . (app()->runningInConsole() ? 'yes' : 'no'));
        dump('Running unit tests: ' . (app()->runningUnitTests() ? 'yes' : 'no'));
        $response->assertStatus(422);
    }

    public function test_user_can_view_ocr_history_item(): void
    {
        $user = User::factory()->create();
        $history = OcrHistory::create([
            'user_id' => $user->id,
            'file_name' => 'test.pdf',
            'file_type' => 'pdf',
            'extracted_text' => 'Sample text',
        ]);

        $response = $this->actingAs($user)->getJson("/dashboard/ocr/history/{$history->id}");
        $response->assertOk()->assertJson(['success' => true]);
    }

    public function test_user_cannot_view_others_ocr_history(): void
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();
        $history = OcrHistory::create([
            'user_id' => $user1->id,
            'file_name' => 'private.pdf',
            'file_type' => 'pdf',
            'extracted_text' => 'Private text',
        ]);

        $response = $this->actingAs($user2)->getJson("/dashboard/ocr/history/{$history->id}");
        $response->assertStatus(404);
    }

    public function test_user_can_delete_own_ocr_history(): void
    {
        $user = User::factory()->create();
        $history = OcrHistory::create([
            'user_id' => $user->id,
            'file_name' => 'delete.pdf',
            'file_type' => 'pdf',
            'extracted_text' => 'To be deleted',
        ]);

        $response = $this->actingAs($user)->deleteJson("/dashboard/ocr/history/{$history->id}");
        $response->assertOk()->assertJson(['success' => true]);
    }

    public function test_user_can_paginate_ocr_history(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->getJson('/dashboard/ocr/history-paginate');
        $response->assertOk()->assertJson(['success' => true]);
    }
}
