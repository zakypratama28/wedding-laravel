<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('wedding_invitations', function (Blueprint $table) {
            if (! Schema::hasColumn('wedding_invitations', 'bank_name')) {
                $table->string('bank_name', 100)->nullable()->after('love_story');
            }
            if (! Schema::hasColumn('wedding_invitations', 'bank_account_number')) {
                $table->string('bank_account_number', 100)->nullable()->after('bank_name');
            }
            if (! Schema::hasColumn('wedding_invitations', 'bank_account_name')) {
                $table->string('bank_account_name', 100)->nullable()->after('bank_account_number');
            }
        });
    }

    public function down(): void
    {
        Schema::table('wedding_invitations', function (Blueprint $table) {
            $table->dropColumn(['bank_name', 'bank_account_number', 'bank_account_name']);
        });
    }
};
