<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone')->nullable()->after('email');
            $table->text('bio')->nullable()->after('phone');
            $table->string('avatar')->nullable()->after('bio');
            $table->string('cv_file_path')->nullable()->after('avatar');
            $table->string('facebook_url')->nullable()->after('avatar');
            $table->string('twitter_url')->nullable()->after('facebook_url');
            $table->string('linkedin_url')->nullable()->after('twitter_url');
            $table->string('github_url')->nullable()->after('linkedin_url');
            $table->boolean('public_profile_enabled')->default(false)->after('github_url');
            $table->boolean('show_certificates_public')->default(false)->after('public_profile_enabled');
            $table->boolean('show_enrollments_public')->default(false)->after('show_certificates_public');
            $table->boolean('show_courses_public')->default(false)->after('show_enrollments_public');
            $table->boolean('show_social_links_public')->default(true)->after('show_courses_public');
            $table->boolean('show_cv_public')->default(false)->after('show_social_links_public');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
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
            ]);
        });
    }
};
