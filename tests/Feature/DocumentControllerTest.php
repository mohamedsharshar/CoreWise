<?php

namespace Tests\Feature;

use App\Models\Document;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DocumentControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
    }

    public function test_guest_cannot_access_documents(): void
    {
        $response = $this->get('/documents');
        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_can_view_documents(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/documents');
        $response->assertOk();
    }

    public function test_user_can_upload_document(): void
    {
        $user = User::factory()->create();
        $file = UploadedFile::fake()->create('test-doc.pdf', 1024, 'application/pdf');

        $response = $this->actingAs($user)->post('/documents', [
            'file' => $file,
            'title' => [
                'en' => 'Test Document',
                'ar' => 'مستند اختباري',
            ],
            'category' => 'other',
        ]);

        $response->assertStatus(200)->assertJson(['success' => true]);
    }

    public function test_upload_rejects_invalid_file(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson('/documents', [
            'title' => [
                'en' => 'Bad Upload',
                'ar' => 'رفع سيء',
            ],
        ]);

        $response->assertStatus(422);
    }

    public function test_user_can_delete_own_document(): void
    {
        $user = User::factory()->create();
        $document = Document::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->delete("/documents/{$document->id}");
        $response->assertStatus(200);
    }

    public function test_user_cannot_delete_other_users_document(): void
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();
        $document = Document::factory()->create(['user_id' => $user1->id]);

        $response = $this->actingAs($user2)->delete("/documents/{$document->id}");
        $response->assertStatus(403);
    }
}
