<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('invitation_themes', function (Blueprint $table) {
            $table->string('category', 50)->default('modern')->change();
        });
    }

    public function down(): void
    {
        Schema::table('invitation_themes', function (Blueprint $table) {
            $table->enum('category', ['elegant', 'minimalist', 'rustic', 'modern', 'traditional', 'floral'])->default('modern')->change();
        });
    }
};
