<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Support\Facades\Storage;
use App\Models\Certificate;


class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasApiTokens, HasRoles;

    /**
     * The guard name for Spatie permissions
     *
     * @var string
     */
    protected $guard_name = 'api';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'bio',
        'avatar',
        'cv_file_path',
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
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'public_profile_enabled' => 'boolean',
            'show_certificates_public' => 'boolean',
            'show_enrollments_public' => 'boolean',
            'show_courses_public' => 'boolean',
            'show_social_links_public' => 'boolean',
            'show_cv_public' => 'boolean',
            'password' => 'hashed',
        ];
    }

    protected $appends = ['avatar_url', 'cv_file_url'];

    public function getAvatarAttribute($value)
    {
        if (!$value) {
            return null;
        }

        if (str_starts_with($value, 'http://') || str_starts_with($value, 'https://') || str_starts_with($value, '/storage/')) {
            return $value;
        }

        return Storage::url($value);
    }

    public function getAvatarUrlAttribute(): ?string
    {
        $avatar = $this->getRawOriginal('avatar');

        if (!$avatar) {
            return null;
        }

        if (str_starts_with($avatar, 'http://') || str_starts_with($avatar, 'https://')) {
            return $avatar;
        }

        return url(Storage::url($avatar));
    }

    public function getCvFileUrlAttribute(): ?string
    {
        $cvFilePath = $this->getRawOriginal('cv_file_path');

        if (!$cvFilePath) {
            return null;
        }

        if (str_starts_with($cvFilePath, 'http://') || str_starts_with($cvFilePath, 'https://')) {
            return $cvFilePath;
        }

        return url(Storage::url($cvFilePath));
    }

    // Instructor relationships
    public function teachingCourses()
    {
        return $this->hasMany(Course::class, 'instructor_id');
    }

    // Student relationships
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    public function enrolledCourses()
    {
        return $this->belongsToMany(Course::class, 'enrollments');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function lessonProgress()
    {
        return $this->hasMany(LessonProgress::class);
    }

    public function certificates()
    {
        return $this->hasMany(Certificate::class);
    }

    public function favoriteCourses()
    {
        return $this->belongsToMany(Course::class, 'favorites')->withTimestamps();
    }

    public function publicCertificates()
    {
        return $this->hasMany(Certificate::class);
    }
}

