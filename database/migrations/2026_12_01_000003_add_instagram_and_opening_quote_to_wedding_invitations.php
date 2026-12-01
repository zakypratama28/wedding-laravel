<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('wedding_invitations', function (Blueprint $table) {
            $table->string('bride_instagram', 100)->nullable()->after('bride_mother');
            $table->string('groom_instagram', 100)->nullable()->after('groom_mother');
            $table->text('opening_quote')->nullable()->after('love_story');
        });
    }

    public function down(): void
    {
        Schema::table('wedding_invitations', function (Blueprint $table) {
            $table->dropColumn(['bride_instagram', 'groom_instagram', 'opening_quote']);
        });
    }
};
