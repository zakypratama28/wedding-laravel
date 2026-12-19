<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('invitation_themes')
            ->where(fn ($query) => $query->where('slug', 'islamic-gold')->orWhere('template_file', 'islamic-gold'))
            ->update([
                'name' => 'Romantic 01',
                'slug' => 'romantic-01',
                'description' => 'Tema romantis modern dengan cover slide, hitung mundur, cerita perjalanan cinta, galeri, guestbook, dan amplop digital.',
                'category' => 'modern',
                'thumbnail' => 'themes/romantic-01.jpg',
                'template_file' => 'romantic-01',
            ]);
    }

    public function down(): void
    {
        DB::table('invitation_themes')
            ->where(fn ($query) => $query->where('slug', 'romantic-01')->orWhere('template_file', 'romantic-01'))
            ->update([
                'name' => 'Islamic Royal Gold',
                'slug' => 'islamic-gold',
                'description' => 'Desain islami mewah bernuansa royal gold terinspirasi IndoInvite, dilengkapi ayat suci Al-Quran dan ornamen kubah masjid.',
                'category' => 'islamic',
                'thumbnail' => 'themes/islamic-gold.jpg',
                'template_file' => 'islamic-gold',
            ]);
    }
};