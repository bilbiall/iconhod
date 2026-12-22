<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            // Builder blocks (text, photos, gallery...). Older posts keep using `body` until they are edited.
            $table->json('content')->nullable()->after('body');
            // Demo photo used as the cover until one is uploaded (set by templates)
            $table->string('cover_preset', 60)->nullable()->after('layout');
        });
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropColumn(['content', 'cover_preset']);
        });
    }
};
