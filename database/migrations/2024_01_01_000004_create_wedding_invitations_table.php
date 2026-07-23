<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('wedding_invitations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('theme_id')->nullable()->constrained('invitation_themes')->onDelete('set null');
            $table->string('invitation_code', 50)->unique()->nullable();
            $table->string('bride_name', 100);
            $table->string('bride_father', 100)->nullable();
            $table->string('bride_mother', 100)->nullable();
            $table->string('groom_name', 100);
            $table->string('groom_father', 100)->nullable();
            $table->string('groom_mother', 100)->nullable();
            $table->date('wedding_date')->nullable();
            $table->time('wedding_time')->nullable();
            $table->date('akad_date')->nullable();
            $table->time('akad_time')->nullable();
            $table->string('venue_name', 255)->nullable();
            $table->text('venue_address')->nullable();
            $table->text('venue_map_link')->nullable();
            $table->string('reception_venue', 255)->nullable();
            $table->text('reception_address')->nullable();
            $table->text('love_story')->nullable();
            $table->string('cover_photo', 255)->nullable();
            $table->json('gallery_photos')->nullable();
            $table->string('custom_music', 255)->nullable();
            $table->enum('status', ['draft', 'published', 'expired'])->default('draft');
            $table->unsignedInteger('views_count')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wedding_invitations');
    }
};
