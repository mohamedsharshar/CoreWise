<?php

namespace Tests\Feature;

use App\Models\DocumentFolder;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DocumentFolderControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
    }

    public function test_guest_cannot_access_file_manager(): void
    {
        $response = $this->get('/dashboard/file-manager');
        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_can_access_file_manager(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/dashboard/file-manager');
        $response->assertOk();
    }

    public function test_user_can_create_folder(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson('/dashboard/folders', [
            'name' => [
                'en' => 'My New Folder',
                'ar' => 'مجلدي الجديد'
            ],
        ]);

        $response->assertStatus(200)->assertJson(['success' => true]);
        
        $folder = DocumentFolder::where('user_id', $user->id)->first();
        $this->assertNotNull($folder);
        $this->assertEquals('My New Folder', $folder->getTranslation('name', 'en'));
    }

    public function test_create_folder_requires_name(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson('/dashboard/folders', []);
        $response->assertStatus(422);
    }

    public function test_user_can_update_folder(): void
    {
        $user = User::factory()->create();
        $folder = DocumentFolder::create([
            'name' => ['en' => 'Old Name', 'ar' => 'الاسم القديم'],
            'user_id' => $user->id,
        ]);

        $response = $this->actingAs($user)->patchJson("/dashboard/folders/{$folder->id}", [
            'name' => [
                'en' => 'New Name',
                'ar' => 'الاسم الجديد'
            ],
        ]);

        $response->assertOk();
        
        $folder->refresh();
        $this->assertEquals('New Name', $folder->getTranslation('name', 'en'));
    }

    public function test_user_can_delete_own_folder(): void
    {
        $user = User::factory()->create();
        $folder = DocumentFolder::create([
            'name' => ['en' => 'Delete Me', 'ar' => 'احذفني'],
            'user_id' => $user->id,
        ]);

        $response = $this->actingAs($user)->deleteJson("/dashboard/folders/{$folder->id}");
        $response->assertOk();
        $this->assertDatabaseMissing('document_folders', ['id' => $folder->id]);
    }

    public function test_user_can_upload_document_to_folder(): void
    {
        $user = User::factory()->create();
        $folder = DocumentFolder::create([
            'name' => ['en' => 'Uploads', 'ar' => 'مرفوعات'],
            'user_id' => $user->id,
        ]);
        $file = UploadedFile::fake()->create('report.pdf', 500, 'application/pdf');

        $response = $this->actingAs($user)->post('/dashboard/file-manager/upload', [
            'file' => $file,
            'folder_id' => $folder->id,
        ]);

        $response->assertStatus(200);
    }

    public function test_user_can_search_users_for_sharing(): void
    {
        $user = User::factory()->create();
        User::factory()->create(['name' => 'Ahmed Mohamed']);

        $response = $this->actingAs($user)->getJson('/dashboard/users/search?search=Ahmed');
        $response->assertOk();
    }
}
