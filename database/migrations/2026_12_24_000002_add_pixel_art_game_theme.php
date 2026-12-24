<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        DB::table('invitation_themes')->updateOrInsert(
            ['slug' => 'pixel-art-game'],
            [
                'name' => 'Pixel Art Game',
                'category' => 'modern',
                'description' => 'Undangan pernikahan bergaya pixel art 16-bit: taman interaktif dengan papan mading, galeri, amplop digital, roda hadiah, dan pelaminan.',
                'thumbnail' => 'themes/pixel-art-game.jpg',
                'template_file' => 'pixel-art-game',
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
        DB::table('invitation_themes')->where('slug', 'pixel-art-game')->delete();
    }
};
