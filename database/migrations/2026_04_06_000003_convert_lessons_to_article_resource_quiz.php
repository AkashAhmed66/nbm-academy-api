<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('lessons', 'resource_type')) {
            Schema::table('lessons', function (Blueprint $table) {
                $table->string('resource_type')->nullable()->after('type');
            });
        }

        // Expand enum first so 'resource' is a valid intermediate value.
        DB::statement("ALTER TABLE lessons MODIFY type ENUM('video','article','resource','quiz') NOT NULL DEFAULT 'video'");

        DB::statement("UPDATE lessons SET resource_type = 'video_file' WHERE type = 'video' AND video_file_path IS NOT NULL");
        DB::statement("UPDATE lessons SET resource_type = 'video_link' WHERE type = 'video' AND resource_type IS NULL");
        DB::statement("UPDATE lessons SET type = 'resource' WHERE type = 'video'");

        DB::statement("ALTER TABLE lessons MODIFY type ENUM('article','resource','quiz') NOT NULL DEFAULT 'article'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE lessons MODIFY type ENUM('video','article','resource','quiz') NOT NULL DEFAULT 'video'");

        DB::statement("UPDATE lessons SET type = 'video' WHERE type = 'resource' AND resource_type IN ('video_link', 'video_file')");

        DB::statement("ALTER TABLE lessons MODIFY type ENUM('video','article','quiz') NOT NULL DEFAULT 'video'");

        if (Schema::hasColumn('lessons', 'resource_type')) {
            Schema::table('lessons', function (Blueprint $table) {
                $table->dropColumn('resource_type');
            });
        }
    }
};
