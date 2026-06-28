<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile.
     */
    public function index(Request $request): View
    {
        $folders = \App\Models\DocumentFolder::withCount('documents')
            ->orderBy('order')
            ->get();

        $user = $request->user();

        return view('profile.index', [
            'user' => $user->load('manager'),
            'pendingTasks' => \App\Models\Task::where('assigned_to', $user->id)
                ->whereIn('status', ['pending', 'in_progress'])
                ->count(),
            'documents' => \App\Models\Document::where('user_id', $user->id)
                ->latest()
                ->limit(10)
                ->get(),
            'folders' => $folders,
        ]);
    }

    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validated();

        // Handle skills - ensure it's an array or null
        if ($request->has('skills')) {
            $skills = $request->input('skills');

            if (is_array($skills)) {
                // Filter out empty values
                $skills = array_filter($skills, function ($skill) {
                    return ! empty(trim($skill));
                });
                $validated['skills'] = ! empty($skills) ? array_values($skills) : null;
            } elseif (is_string($skills)) {
                // If comma-separated string
                $validated['skills'] = ! empty($skills)
                    ? array_map('trim', explode(',', $skills))
                    : null;
            } else {
                $validated['skills'] = null;
            }
        } else {
            $validated['skills'] = null;
        }

        $user->fill($validated);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return Redirect::route('profile.index')->with('success', __('profile.profile_updated'));
    }

    /**
     * Update the user's avatar.
     */
    public function updateAvatar(Request $request): RedirectResponse|JsonResponse
    {
        $request->validate([
            'avatar' => ['required', 'image', 'max:2048'], // Max 2MB
        ]);

        $user = $request->user();

        // Delete old avatar if exists
        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
            $oldPublicPath = public_path('storage/'.$user->avatar);
            if (File::exists($oldPublicPath)) {
                File::delete($oldPublicPath);
            }
        }

        // Store new avatar
        $path = $request->file('avatar')->store('avatars', 'public');
        $publicPath = public_path('storage/'.$path);
        if (! File::exists($publicPath)) {
            File::ensureDirectoryExists(dirname($publicPath));
            $sourcePath = Storage::disk('public')->path($path);
            if (File::exists($sourcePath)) {
                File::copy($sourcePath, $publicPath);
            }
        }
        $user->update(['avatar' => $path]);

        // Return JSON for AJAX requests
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => __('profile.avatar_updated'),
                'avatar_url' => $user->avatar_url,
            ]);
        }

        return Redirect::route('profile.index')->with('success', __('profile.avatar_updated'));
    }

    /**
     * Update the user's skills via AJAX.
     */
    public function updateSkills(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'skills' => ['nullable', 'array'],
                'skills.*' => ['string', 'max:100'],
            ]);

            $user = $request->user();
            $skills = $request->input('skills', []);

            // Filter out empty skills
            $skills = array_filter($skills, fn ($skill) => ! empty(trim($skill)));
            $skills = array_values($skills); // Re-index array

            $user->skills = empty($skills) ? null : $skills;
            $user->save();

            return response()->json([
                'success' => true,
                'message' => __('profile.skills_updated'),
                'skills' => $user->fresh()->skills,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
