<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('wedding_invitations', function (Blueprint $table) {
            $table->text('adat_notes')->nullable()->after('love_story');
        });
    }

    public function down(): void
    {
        Schema::table('wedding_invitations', function (Blueprint $table) {
            $table->dropColumn('adat_notes');
        });
    }
};
