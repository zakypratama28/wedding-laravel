<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('wedding_invitations', function (Blueprint $table) {
            if (! Schema::hasColumn('wedding_invitations', 'bride_photo')) {
                $table->string('bride_photo', 255)->nullable()->after('bride_mother');
            }
            if (! Schema::hasColumn('wedding_invitations', 'groom_photo')) {
                $table->string('groom_photo', 255)->nullable()->after('groom_mother');
            }
        });
    }

    public function down(): void
    {
        Schema::table('wedding_invitations', function (Blueprint $table) {
            $table->dropColumn(['bride_photo', 'groom_photo']);
        });
    }
};
