<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('wedding_invitations', function (Blueprint $table) {
            if (! Schema::hasColumn('wedding_invitations', 'love_story_milestones')) {
                $table->json('love_story_milestones')->nullable()->after('love_story');
            }
        });
    }

    public function down(): void
    {
        Schema::table('wedding_invitations', function (Blueprint $table) {
            $table->dropColumn('love_story_milestones');
        });
    }
};
