<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            // thumbnail_path: local uploaded file path (separate from thumbnail URL)
            $table->string('thumbnail_path')->nullable()->after('thumbnail');
            // video_type: 'file' or 'youtube' — helps frontend render correctly
            $table->enum('video_type', ['file', 'youtube'])->default('file')->after('media_url');
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn(['thumbnail_path', 'video_type']);
        });
    }
};
