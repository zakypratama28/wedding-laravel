<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('invitation_themes')->updateOrInsert(
            ['slug' => 'peppy-garden'],
            [
                'name' => 'Peppy Garden',
                'category' => 'floral',
                'description' => 'Nuansa taman hijau sage dan peach dengan kartu floral, countdown, galeri, dan animasi lembut.',
                'thumbnail' => 'themes/peppy-garden.png',
                'template_file' => 'peppy-garden',
                'is_premium' => false,
                'price' => 0,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }

    public function down(): void
    {
        DB::table('invitation_themes')->where('slug', 'peppy-garden')->delete();
    }
};
