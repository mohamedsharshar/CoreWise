<?php

namespace App\Livewire;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class AvatarUpload extends Component
{
    use WithFileUploads;

    public $avatar;

    public $currentAvatar;

    public $uploading = false;

    protected $rules = [
        'avatar' => 'required|image|mimes:jpeg,jpg,png,gif,webp|max:2048', // 2MB max, specific formats
    ];

    protected $messages = [
        'avatar.required' => 'Please select an image',
        'avatar.image' => 'The file must be an image',
        'avatar.mimes' => 'Only JPEG, PNG, GIF, and WebP images are supported',
        'avatar.max' => 'The image size must not exceed 2MB',
    ];

    public function mount()
    {
        $this->currentAvatar = auth()->user()->avatar_url;
    }

    public function updatedAvatar()
    {
        $this->validate();
        $this->uploadAvatar();
    }

    public function uploadAvatar()
    {
        $this->validate();

        $this->uploading = true;

        try {
            $user = auth()->user();

            // Delete old avatar if exists
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
                $oldPublicPath = public_path('storage/'.$user->avatar);
                if (File::exists($oldPublicPath)) {
                    File::delete($oldPublicPath);
                }
            }

            // Store new avatar
            $path = $this->avatar->store('avatars', 'public');
            $publicPath = public_path('storage/'.$path);
            if (! File::exists($publicPath)) {
                File::ensureDirectoryExists(dirname($publicPath));
                $sourcePath = Storage::disk('public')->path($path);
                if (File::exists($sourcePath)) {
                    File::copy($sourcePath, $publicPath);
                }
            }
            $user->update(['avatar' => $path]);

            // Update current avatar URL
            $this->currentAvatar = $user->fresh()->avatar_url;

            session()->flash('avatar-success', __('profile.avatar_updated'));

            // Dispatch browser event to update avatar in navbar
            $this->dispatch('avatar-updated', avatarUrl: $this->currentAvatar);

            $this->reset('avatar');

        } catch (\Exception $e) {
            session()->flash('avatar-error', __('profile.upload_error'));
        } finally {
            $this->uploading = false;
        }
    }

    public function render()
    {
        return view('livewire.avatar-upload');
    }
}
