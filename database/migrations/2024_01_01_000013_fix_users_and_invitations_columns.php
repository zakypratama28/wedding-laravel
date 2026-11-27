<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('wedding_invitations', function (Blueprint $table) {
            $table->string('custom_music', 500)->nullable()->change();
        });

        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE users MODIFY role_id BIGINT UNSIGNED NULL DEFAULT NULL');
        } else {
            Schema::table('users', function (Blueprint $table) {
                $table->unsignedBigInteger('role_id')->nullable()->default(null)->change();
            });
        }
    }

    public function down(): void
    {
        Schema::table('wedding_invitations', function (Blueprint $table) {
            $table->string('custom_music', 255)->nullable()->change();
        });

        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE users MODIFY role_id BIGINT UNSIGNED NOT NULL DEFAULT 2');
        } else {
            Schema::table('users', function (Blueprint $table) {
                $table->unsignedBigInteger('role_id')->default(2)->nullable(false)->change();
            });
        }
    }
};
