<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('invitation_themes')
            ->where(fn ($query) => $query->where('slug', 'navy-elegance')->orWhere('template_file', 'navy-elegance'))
            ->update([
                'name' => 'Timeless Noir',
                'slug' => 'timeless-noir',
                'description' => 'Tema sinematik hitam-ivory dengan foto full-bleed, kartu kaca gelap, tipografi klasik, dan sentuhan maroon.',
                'category' => 'elegant',
                'thumbnail' => 'themes/timeless-noir.jpg',
                'template_file' => 'timeless-noir',
            ]);
    }

    public function down(): void
    {
        DB::table('invitation_themes')
            ->where(fn ($query) => $query->where('slug', 'timeless-noir')->orWhere('template_file', 'timeless-noir'))
            ->update([
                'name' => 'Navy Elegance',
                'slug' => 'navy-elegance',
                'description' => 'Nuansa biru dongker berpadu aksen champagne gold untuk kesan mewah dan tenang.',
                'category' => 'elegant',
                'thumbnail' => 'themes/navy-elegance.jpg',
                'template_file' => 'navy-elegance',
            ]);
    }
};
