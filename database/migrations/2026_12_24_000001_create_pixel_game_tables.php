<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('game_prizes')) {
            Schema::create('game_prizes', function (Blueprint $table) {
                $table->id();
                $table->foreignId('invitation_id')->constrained('wedding_invitations')->onDelete('cascade');
                $table->string('name', 120);
                $table->text('description')->nullable();
                $table->unsignedInteger('stock')->default(0);
                $table->unsignedInteger('weight')->default(1);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('game_guest_tokens')) {
            Schema::create('game_guest_tokens', function (Blueprint $table) {
                $table->id();
                $table->foreignId('invitation_id')->constrained('wedding_invitations')->onDelete('cascade');
                $table->string('guest_name', 100)->nullable();
                $table->string('token', 80)->unique();
                $table->timestamp('spun_at')->nullable();
                $table->foreignId('prize_id')->nullable()->constrained('game_prizes')->onDelete('set null');
                $table->string('claim_code', 40)->nullable()->unique();
                $table->timestamp('claimed_at')->nullable();
                $table->timestamps();
            });
        }

        $now = now();

        DB::table('invitation_themes')->updateOrInsert(
            ['slug' => 'pixel-love-story'],
            [
                'name' => 'Pixel Love Story',
                'category' => 'modern',
                'description' => 'Undangan pernikahan berbentuk game pixel 2D hitam-emas, dengan jalan cerita interaktif, galeri, amplop digital, dan roda hadiah.',
                'thumbnail' => 'themes/pixel-love-story.jpg',
                'template_file' => 'pixel-love-story',
                'event_type' => 'wedding',
                'is_premium' => false,
                'price' => 0,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]
        );
    }

    public function down(): void
    {
        DB::table('invitation_themes')->where('slug', 'pixel-love-story')->delete();
        Schema::dropIfExists('game_guest_tokens');
        Schema::dropIfExists('game_prizes');
    }
};
