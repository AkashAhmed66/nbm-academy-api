<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\InstructorApplication;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class InstructorApplicationController extends Controller
{
    private function storeCvFile(Request $request): ?string
    {
        if (!$request->hasFile('cv_file')) {
            return null;
        }

        return $request->file('cv_file')->store('instructor-applications/cvs', 'public');
    }

    public function index(Request $request)
    {
        $applications = InstructorApplication::with(['user', 'reviewer'])
            ->orderByDesc('created_at')
            ->paginate($request->input('per_page', 15));

        return response()->json($applications);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'expertise' => 'required|string|max:255',
            'bio' => 'nullable|string',
            'cv_file' => 'required|file|mimes:pdf,doc,docx|max:10240',
        ]);

        $existingApplication = InstructorApplication::where('email', $request->email)
            ->whereIn('status', ['pending'])
            ->first();

        if ($existingApplication) {
            return response()->json([
                'message' => 'An application is already pending for this email address.',
            ], 409);
        }

        $user = User::where('email', $request->email)->first();

        $application = InstructorApplication::create([
            'user_id' => $user?->id,
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'expertise' => $request->expertise,
            'bio' => $request->bio,
            'cv_file_path' => $this->storeCvFile($request),
            'status' => 'pending',
        ]);

        return response()->json([
            'message' => 'Application submitted successfully',
            'application' => $application,
        ], 201);
    }

    public function update(Request $request, int $id)
    {
        $application = InstructorApplication::findOrFail($id);

        $request->validate([
            'status' => 'required|in:approved,rejected',
            'review_notes' => 'nullable|string',
        ]);

        $application->status = $request->status;
        $application->review_notes = $request->review_notes;
        $application->reviewed_by = Auth::id();
        $application->reviewed_at = now();
        $application->save();

        if ($request->status === 'approved') {
            $user = $application->user ?: User::where('email', $application->email)->first();

            if ($user) {
                $user->assignRole('instructor');
                $application->user_id = $user->id;
                $application->save();
            }
        }

        return response()->json([
            'message' => 'Application status updated successfully',
            'application' => $application->fresh(['user', 'reviewer']),
        ]);
    }

    public function show(int $id)
    {
        $application = InstructorApplication::with(['user', 'reviewer'])->findOrFail($id);

        return response()->json($application);
    }

    public function destroy(int $id)
    {
        $application = InstructorApplication::findOrFail($id);

        if ($application->cv_file_path) {
            Storage::disk('public')->delete($application->cv_file_path);
        }

        $application->delete();

        return response()->json([
            'message' => 'Application deleted successfully',
        ]);
    }
}
