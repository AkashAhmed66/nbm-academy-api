<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    private function normalizeAvatarUrl(?string $avatarPath): ?string
    {
        if (!$avatarPath) {
            return null;
        }

        if (str_starts_with($avatarPath, 'http://') || str_starts_with($avatarPath, 'https://')) {
            return $avatarPath;
        }

        $normalizedPath = preg_replace('#^/?storage/#', '', $avatarPath) ?? $avatarPath;

        return asset(Storage::url($normalizedPath));
    }

    private function transformUser($user): array
    {
        $avatarPath = $user->avatar;

        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'bio' => $user->bio,
            'avatar' => $avatarPath,
            'avatar_url' => $this->normalizeAvatarUrl($avatarPath),
            'facebook_url' => $user->facebook_url,
            'twitter_url' => $user->twitter_url,
            'linkedin_url' => $user->linkedin_url,
            'github_url' => $user->github_url,
            'roles' => $user->roles,
            'permissions' => $user->permissions,
            'all_permissions' => $user->getAllPermissions()->values(),
        ];
    }

    public function show(Request $request)
    {
        $user = $request->user()->load('roles', 'permissions');

        return response()->json($this->transformUser($user));
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'phone' => 'nullable|string|max:30',
            'bio' => 'nullable|string|max:2000',
            'facebook_url' => 'nullable|url|max:255',
            'twitter_url' => 'nullable|url|max:255',
            'linkedin_url' => 'nullable|url|max:255',
            'github_url' => 'nullable|url|max:255',
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:5120',
        ]);

        if ($request->hasFile('avatar')) {
            $existingAvatar = $user->getRawOriginal('avatar');
            if ($existingAvatar && !str_starts_with($existingAvatar, 'http://') && !str_starts_with($existingAvatar, 'https://')) {
                Storage::disk('public')->delete($existingAvatar);
            }

            $user->avatar = $request->file('avatar')->store('profiles/avatars', 'public');
        }

        $fields = [
            'name',
            'phone',
            'bio',
            'facebook_url',
            'twitter_url',
            'linkedin_url',
            'github_url',
        ];

        foreach ($fields as $field) {
            if ($request->has($field)) {
                $user->{$field} = $request->input($field);
            }
        }

        $user->save();
        $user->load('roles', 'permissions');

        return response()->json([
            'message' => 'Profile updated successfully',
            'user' => $this->transformUser($user),
        ]);
    }
}
