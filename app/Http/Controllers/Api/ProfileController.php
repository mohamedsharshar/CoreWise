<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Get the authenticated user's full profile.
     */
    public function show(Request $request): JsonResponse
    {
        $user = $request->user()->load(['manager', 'company']);

        return response()->json([
            'success' => true,
            'data' => new UserResource($user),
        ]);
    }

    /**
     * Update the authenticated user's profile information.
     */
    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'phone_secondary' => 'nullable|string|max:20',
            'birth_date' => 'nullable|date',
            'nationality' => 'nullable|string|max:100',
            'gender' => 'nullable|string|in:male,female',
            'marital_status' => 'nullable|string|max:50',
            'national_id' => 'nullable|string|max:50',
            'linkedin' => 'nullable|url|max:255',
            'city' => 'nullable|string|max:100',
            'district' => 'nullable|string|max:100',
            'street' => 'nullable|string|max:255',
            'building_number' => 'nullable|string|max:50',
            'zip_code' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:100',
            'bio' => 'nullable|string|max:1000',
            'skills' => 'nullable|array',
            'skills.*' => 'string|max:100',
        ]);

        // Filter empty skills
        if (isset($validated['skills'])) {
            $skills = array_filter($validated['skills'], fn ($skill) => ! empty(trim($skill)));
            $validated['skills'] = ! empty($skills) ? array_values($skills) : null;
        }

        $user = $request->user();
        $user->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Profile updated successfully',
            'data' => new UserResource($user->fresh()->load(['manager', 'company'])),
        ]);
    }

    /**
     * Update the authenticated user's avatar.
     */
    public function updateAvatar(Request $request): JsonResponse
    {
        $request->validate([
            'avatar' => ['required', 'image', 'max:2048'],
        ]);

        $user = $request->user();

        // Delete old avatar if exists
        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
            $oldPublicPath = public_path('storage/' . $user->avatar);
            if (File::exists($oldPublicPath)) {
                File::delete($oldPublicPath);
            }
        }

        // Store new avatar
        $path = $request->file('avatar')->store('avatars', 'public');
        $publicPath = public_path('storage/' . $path);
        if (! File::exists($publicPath)) {
            File::ensureDirectoryExists(dirname($publicPath));
            $sourcePath = Storage::disk('public')->path($path);
            if (File::exists($sourcePath)) {
                File::copy($sourcePath, $publicPath);
            }
        }

        $user->update(['avatar' => $path]);

        return response()->json([
            'success' => true,
            'message' => 'Avatar updated successfully',
            'avatar_url' => $user->fresh()->avatar_url,
        ]);
    }
}
