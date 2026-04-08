<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    private function normalizeFileUrl(?string $path): ?string
    {
        if (!$path) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        return url(Storage::url($path));
    }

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
            'cv_file_path' => $user->cv_file_path,
            'cv_file_url' => $this->normalizeFileUrl($user->cv_file_path),
            'facebook_url' => $user->facebook_url,
            'twitter_url' => $user->twitter_url,
            'linkedin_url' => $user->linkedin_url,
            'github_url' => $user->github_url,
            'public_profile_enabled' => (bool) $user->public_profile_enabled,
            'show_certificates_public' => (bool) $user->show_certificates_public,
            'show_enrollments_public' => (bool) $user->show_enrollments_public,
            'show_courses_public' => (bool) $user->show_courses_public,
            'show_social_links_public' => (bool) $user->show_social_links_public,
            'show_cv_public' => (bool) $user->show_cv_public,
            'roles' => $user->roles,
            'permissions' => $user->permissions,
            'all_permissions' => $user->getAllPermissions()->values(),
        ];
    }

    private function transformPublicUser($user): array
    {
        $avatarPath = $user->avatar;
        $roles = $user->roles->pluck('name')->values();
        $isInstructor = $roles->contains(fn ($role) => strtolower((string) $role) === 'instructor');

        $publishedCourses = collect();
        if ($isInstructor && $user->show_courses_public) {
            $publishedCourses = Course::with(['category'])
                ->withCount('enrollments as total_students')
                ->where('instructor_id', $user->id)
                ->where('status', 'published')
                ->orderByDesc('created_at')
                ->get();
        }

        $certificates = collect();
        if ($user->show_certificates_public) {
            $certificates = Certificate::with(['course:id,title,slug,thumbnail'])
                ->where('user_id', $user->id)
                ->orderByDesc('issued_at')
                ->get();
        }

        $enrollments = collect();
        if ($user->show_enrollments_public) {
            $enrollments = Enrollment::with(['course:id,title,slug,thumbnail'])
                ->where('user_id', $user->id)
                ->orderByDesc('enrolled_at')
                ->get();
        }

        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'bio' => $user->bio,
            'avatar' => $avatarPath,
            'avatar_url' => $this->normalizeAvatarUrl($avatarPath),
            'cv_file_path' => $user->show_cv_public ? $user->cv_file_path : null,
            'cv_file_url' => $user->show_cv_public ? $this->normalizeFileUrl($user->cv_file_path) : null,
            'facebook_url' => $user->show_social_links_public ? $user->facebook_url : null,
            'twitter_url' => $user->show_social_links_public ? $user->twitter_url : null,
            'linkedin_url' => $user->show_social_links_public ? $user->linkedin_url : null,
            'github_url' => $user->show_social_links_public ? $user->github_url : null,
            'roles' => $roles,
            'public_profile_enabled' => (bool) $user->public_profile_enabled,
            'show_certificates_public' => (bool) $user->show_certificates_public,
            'show_enrollments_public' => (bool) $user->show_enrollments_public,
            'show_courses_public' => (bool) $user->show_courses_public,
            'show_social_links_public' => (bool) $user->show_social_links_public,
            'show_cv_public' => (bool) $user->show_cv_public,
            'published_courses' => $publishedCourses->map(function ($course) {
                return [
                    'id' => $course->id,
                    'title' => $course->title,
                    'slug' => $course->slug,
                    'thumbnail' => $course->thumbnail,
                    'category' => $course->category ? [
                        'id' => $course->category->id,
                        'name' => $course->category->name,
                    ] : null,
                    'total_students' => $course->total_students,
                    'price' => $course->price,
                    'level' => $course->level,
                ];
            })->values(),
            'certificates' => $certificates->map(function ($certificate) {
                return [
                    'id' => $certificate->id,
                    'certificate_number' => $certificate->certificate_number,
                    'issued_at' => $certificate->issued_at,
                    'course' => $certificate->course ? [
                        'id' => $certificate->course->id,
                        'title' => $certificate->course->title,
                        'slug' => $certificate->course->slug,
                        'thumbnail' => $certificate->course->thumbnail,
                    ] : null,
                ];
            })->values(),
            'enrollments' => $enrollments->map(function ($enrollment) {
                return [
                    'id' => $enrollment->id,
                    'enrolled_at' => $enrollment->enrolled_at,
                    'completed_at' => $enrollment->completed_at,
                    'progress' => $enrollment->progress,
                    'course' => $enrollment->course ? [
                        'id' => $enrollment->course->id,
                        'title' => $enrollment->course->title,
                        'slug' => $enrollment->course->slug,
                        'thumbnail' => $enrollment->course->thumbnail,
                    ] : null,
                ];
            })->values(),
            'stats' => [
                'published_courses' => $isInstructor ? Course::where('instructor_id', $user->id)->where('status', 'published')->count() : 0,
                'certificates' => Certificate::where('user_id', $user->id)->count(),
                'enrollments' => Enrollment::where('user_id', $user->id)->count(),
            ],
        ];
    }

    public function show(Request $request)
    {
        $user = $request->user()->load('roles', 'permissions');

        return response()->json($this->transformUser($user));
    }

    public function publicShow($id)
    {
        $user = User::with(['roles', 'permissions'])->findOrFail($id);

        if (!$user->public_profile_enabled) {
            return response()->json(['message' => 'Public profile is not available.'], 404);
        }

        return response()->json($this->transformPublicUser($user));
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
            'cv_file' => 'nullable|file|mimes:pdf,doc,docx|max:10240',
            'public_profile_enabled' => 'sometimes|boolean',
            'show_certificates_public' => 'sometimes|boolean',
            'show_enrollments_public' => 'sometimes|boolean',
            'show_courses_public' => 'sometimes|boolean',
            'show_social_links_public' => 'sometimes|boolean',
            'show_cv_public' => 'sometimes|boolean',
        ]);

        if ($request->hasFile('avatar')) {
            $existingAvatar = $user->getRawOriginal('avatar');
            if ($existingAvatar && !str_starts_with($existingAvatar, 'http://') && !str_starts_with($existingAvatar, 'https://')) {
                Storage::disk('public')->delete($existingAvatar);
            }

            $user->avatar = $request->file('avatar')->store('profiles/avatars', 'public');
        }

        if ($request->hasFile('cv_file')) {
            $existingCvFile = $user->getRawOriginal('cv_file_path');
            if ($existingCvFile && !str_starts_with($existingCvFile, 'http://') && !str_starts_with($existingCvFile, 'https://')) {
                Storage::disk('public')->delete($existingCvFile);
            }

            $user->cv_file_path = $request->file('cv_file')->store('profiles/cvs', 'public');
        }

        $fields = [
            'name',
            'phone',
            'bio',
            'facebook_url',
            'twitter_url',
            'linkedin_url',
            'github_url',
            'public_profile_enabled',
            'show_certificates_public',
            'show_enrollments_public',
            'show_courses_public',
            'show_social_links_public',
            'show_cv_public',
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
