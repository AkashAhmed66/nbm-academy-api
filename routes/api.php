<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CourseController;
use App\Http\Controllers\Api\SectionController;
use App\Http\Controllers\Api\LessonController;
use App\Http\Controllers\Api\EnrollmentController;
use App\Http\Controllers\Api\ReviewController;
use App\Http\Controllers\Api\ProgressController;
use App\Http\Controllers\Api\CertificateController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\RoleController;
use App\Http\Controllers\Api\PermissionController;
use App\Http\Controllers\Api\InstructorApplicationController;
use App\Http\Controllers\Api\FavoriteController;
use App\Http\Controllers\Api\ProfileController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Public course browsing
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/categories/{id}', [CategoryController::class, 'show']);
Route::get('/courses', [CourseController::class, 'index']);
Route::get('/courses/{id}', [CourseController::class, 'show']);
Route::get('/courses/{id}/reviews', [ReviewController::class, 'index']);
    Route::post('/instructor-applications', [InstructorApplicationController::class, 'store']);
Route::get('/public-profiles/{id}', [ProfileController::class, 'publicShow']);

// Public certificate verification (anyone can verify a certificate by its number)
Route::get('/certificates/verify/{number}', [CertificateController::class, 'verify']);
Route::get('/certificates/verify/{number}/pdf', [CertificateController::class, 'verifyPdf']);

// Protected routes (requires authentication)
Route::middleware('auth:api')->group(function () {

    // User profile
    Route::get('/profile', [ProfileController::class, 'show']);
    Route::post('/profile', [ProfileController::class, 'update']);

    // Category management (Admin/Superadmin only)
    Route::middleware(['role:admin|superadmin'])->group(function () {
        Route::post('/categories', [CategoryController::class, 'store']);
        Route::put('/categories/{id}', [CategoryController::class, 'update']);
        Route::delete('/categories/{id}', [CategoryController::class, 'destroy']);

        // User Management
        Route::get('/users', [UserController::class, 'index']);
        Route::post('/users', [UserController::class, 'store']);
        Route::get('/users/{id}', [UserController::class, 'show']);
        Route::put('/users/{id}', [UserController::class, 'update']);
        Route::delete('/users/{id}', [UserController::class, 'destroy']);

        // Role Management
        Route::get('/roles', [RoleController::class, 'index']);
        Route::post('/roles', [RoleController::class, 'store']);
        Route::get('/roles/{id}', [RoleController::class, 'show']);
        Route::put('/roles/{id}', [RoleController::class, 'update']);
        Route::delete('/roles/{id}', [RoleController::class, 'destroy']);

        // Permission Management
        Route::get('/permissions', [PermissionController::class, 'index']);
        Route::post('/permissions', [PermissionController::class, 'store']);
        Route::get('/permissions/{id}', [PermissionController::class, 'show']);
        Route::put('/permissions/{id}', [PermissionController::class, 'update']);
        Route::delete('/permissions/{id}', [PermissionController::class, 'destroy']);
    });

    // Course management for Instructors
    Route::middleware(['role:instructor|admin|superadmin'])->group(function () {
        Route::get('/my-courses', [CourseController::class, 'myCourses']);
        Route::post('/courses', [CourseController::class, 'store']);
        Route::put('/courses/{id}', [CourseController::class, 'update']);
        Route::delete('/courses/{id}', [CourseController::class, 'destroy']);
        Route::post('/courses/{id}/submit', [CourseController::class, 'submitForApproval']);

        // Section management
        Route::get('/courses/{courseId}/sections', [SectionController::class, 'index']);
        Route::post('/sections', [SectionController::class, 'store']);
        Route::put('/sections/{id}', [SectionController::class, 'update']);
        Route::delete('/sections/{id}', [SectionController::class, 'destroy']);

        // Lesson management
        Route::get('/sections/{sectionId}/lessons', [LessonController::class, 'index']);
        Route::post('/lessons', [LessonController::class, 'store']);
        Route::put('/lessons/{id}', [LessonController::class, 'update']);
        Route::delete('/lessons/{id}', [LessonController::class, 'destroy']);

        // Instructor stats
        Route::get('/courses/{courseId}/stats', [EnrollmentController::class, 'courseStats']);
    });

    // Course approval (Admin/Superadmin only)
    Route::middleware(['role:admin|superadmin'])->group(function () {
        Route::get('/courses/pending/all', [CourseController::class, 'pending']);
        Route::post('/courses/{id}/approve', [CourseController::class, 'approve']);
        Route::post('/courses/{id}/reject', [CourseController::class, 'reject']);

        Route::get('/instructor-applications', [InstructorApplicationController::class, 'index']);
        Route::get('/instructor-applications/{id}', [InstructorApplicationController::class, 'show']);
        Route::patch('/instructor-applications/{id}', [InstructorApplicationController::class, 'update']);
        Route::delete('/instructor-applications/{id}', [InstructorApplicationController::class, 'destroy']);

        // Admin review management
        Route::delete('/admin/reviews/{id}', [ReviewController::class, 'adminDestroy']);
        Route::get('/admin/courses/{courseId}/analytics', [CourseController::class, 'adminAnalytics']);
        Route::post('/admin/enroll', [EnrollmentController::class, 'adminEnroll']);
    });

    // Enrollment (User, Instructor, Admin, Superadmin)
    Route::post('/enroll', [EnrollmentController::class, 'enroll']);
    Route::post('/enroll-requests', [EnrollmentController::class, 'enroll']);
    Route::get('/enroll-requests/my', [EnrollmentController::class, 'myRequests']);
    Route::get('/my-enrollments', [EnrollmentController::class, 'myCourses']);
    Route::get('/enrollments/{courseId}', [EnrollmentController::class, 'show']);

    // Enrollment request management (Admin/Superadmin only)
    Route::middleware(['permission:view enroll requests'])->group(function () {
        Route::get('/admin/enroll-requests', [EnrollmentController::class, 'adminRequests']);
    });
    Route::middleware(['permission:manage enroll requests'])->group(function () {
        Route::patch('/admin/enroll-requests/{id}', [EnrollmentController::class, 'reviewRequest']);
    });

    // Favorites
    Route::get('/favorites', [FavoriteController::class, 'index']);
    Route::post('/favorites/{courseId}', [FavoriteController::class, 'store']);
    Route::delete('/favorites/{courseId}', [FavoriteController::class, 'destroy']);

    // Reviews (Enrolled users only)
    Route::post('/reviews', [ReviewController::class, 'store']);
    Route::put('/reviews/{id}', [ReviewController::class, 'update']);
    Route::delete('/reviews/{id}', [ReviewController::class, 'destroy']);

    // Progress tracking
    Route::post('/progress/complete-lesson', [ProgressController::class, 'markLessonComplete']);
    Route::get('/progress/course/{courseId}', [ProgressController::class, 'getCourseProgress']);
    Route::get('/progress/my-progress', [ProgressController::class, 'myProgress']);

    // Certificates
    Route::get('/certificates', [CertificateController::class, 'index']);
    Route::get('/certificates/{courseId}', [CertificateController::class, 'show']);
    Route::get('/certificates/{courseId}/preview', [CertificateController::class, 'preview']);
    Route::get('/certificates/{courseId}/download', [CertificateController::class, 'download']);

});

