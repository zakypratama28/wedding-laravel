<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('invitation_themes')
            ->where(fn ($query) => $query->where('slug', 'timeless-snapshot')->orWhere('template_file', 'timeless-snapshot'))
            ->update([
                'name' => 'Majestic Prada',
                'slug' => 'majestic-prada',
                'description' => 'Tema warisan Jawa/keraton dengan pintu regol emas, ornamen gunungan, warna hijau lacquer, dan tata letak sinematik.',
                'category' => 'traditional',
                'thumbnail' => 'themes/majestic-prada.jpg',
                'template_file' => 'majestic-prada',
            ]);
    }

    public function down(): void
    {
        DB::table('invitation_themes')
            ->where(fn ($query) => $query->where('slug', 'majestic-prada')->orWhere('template_file', 'majestic-prada'))
            ->update([
                'name' => 'Timeless Snapshot',
                'slug' => 'timeless-snapshot',
                'description' => 'Tema modern photo-centric ala Wevitation dengan tampilan galeri estetik, cover fullscreen romantis, dan layout minimalis.',
                'category' => 'modern',
                'thumbnail' => 'themes/timeless-snapshot.jpg',
                'template_file' => 'timeless-snapshot',
            ]);
    }
};
