<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'cv_file_path')) {
                $table->string('cv_file_path')->nullable()->after('avatar');
            }

            if (!Schema::hasColumn('users', 'public_profile_enabled')) {
                $table->boolean('public_profile_enabled')->default(false)->after('github_url');
            }

            if (!Schema::hasColumn('users', 'show_certificates_public')) {
                $table->boolean('show_certificates_public')->default(false)->after('public_profile_enabled');
            }

            if (!Schema::hasColumn('users', 'show_enrollments_public')) {
                $table->boolean('show_enrollments_public')->default(false)->after('show_certificates_public');
            }

            if (!Schema::hasColumn('users', 'show_courses_public')) {
                $table->boolean('show_courses_public')->default(false)->after('show_enrollments_public');
            }

            if (!Schema::hasColumn('users', 'show_social_links_public')) {
                $table->boolean('show_social_links_public')->default(true)->after('show_courses_public');
            }

            if (!Schema::hasColumn('users', 'show_cv_public')) {
                $table->boolean('show_cv_public')->default(false)->after('show_social_links_public');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $columns = [
                'cv_file_path',
                'public_profile_enabled',
                'show_certificates_public',
                'show_enrollments_public',
                'show_courses_public',
                'show_social_links_public',
                'show_cv_public',
            ];

            $existingColumns = array_values(array_filter($columns, fn (string $column): bool => Schema::hasColumn('users', $column)));

            if (!empty($existingColumns)) {
                $table->dropColumn($existingColumns);
            }
        });
    }
};
