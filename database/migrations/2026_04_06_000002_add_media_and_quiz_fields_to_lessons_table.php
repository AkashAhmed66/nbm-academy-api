<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lessons', function (Blueprint $table) {
            $table->string('video_file_path')->nullable()->after('video_url');
            $table->string('pdf_file_path')->nullable()->after('video_file_path');
            $table->string('attachment_file_path')->nullable()->after('pdf_file_path');
            $table->string('pptx_file_path')->nullable()->after('attachment_file_path');
            $table->json('quiz_questions')->nullable()->after('is_preview');
        });
    }

    public function down(): void
    {
        Schema::table('lessons', function (Blueprint $table) {
            $table->dropColumn([
                'video_file_path',
                'pdf_file_path',
                'attachment_file_path',
                'pptx_file_path',
                'quiz_questions',
            ]);
        });
    }
};
