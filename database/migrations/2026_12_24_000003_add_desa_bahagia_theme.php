<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        DB::table('invitation_themes')->updateOrInsert(
            ['slug' => 'desa-bahagia'],
            [
                'name' => 'Desa Bahagia',
                'category' => 'rustic',
                'description' => 'Nuansa pedesaan hijau yang asri dengan pengalaman game pixel interaktif: jelajahi desa, baca undangan, profil & cerita, kirim ucapan, RSVP, dan tanda kasih.',
                'thumbnail' => 'themes/desa-bahagia.jpg',
                'template_file' => 'desa-bahagia',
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
        DB::table('invitation_themes')->where('slug', 'desa-bahagia')->delete();
    }
};
