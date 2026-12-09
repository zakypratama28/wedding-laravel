<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('invitation_themes')
            ->where(fn ($query) => $query->where('slug', 'modern-geometric')->orWhere('template_file', 'modern-geometric'))
            ->update([
                'name' => 'Tayang Perdana',
                'slug' => 'tayang-perdana',
                'description' => 'Tema sinematik ala film dengan cover tiket premiere, panel foto, cerita berscene, dan nuansa Tayang Perdana.',
                'category' => 'modern',
                'thumbnail' => 'themes/tayang-perdana.jpg',
                'template_file' => 'tayang-perdana',
            ]);
    }

    public function down(): void
    {
        DB::table('invitation_themes')
            ->where(fn ($query) => $query->where('slug', 'tayang-perdana')->orWhere('template_file', 'tayang-perdana'))
            ->update([
                'name' => 'Modern Geometric',
                'slug' => 'modern-geometric',
                'description' => 'Tema modern dengan garis geometris tegas, aksen copper, dan tata letak kontemporer.',
                'category' => 'modern',
                'thumbnail' => 'themes/modern-geometric.jpg',
                'template_file' => 'modern-geometric',
            ]);
    }
};
