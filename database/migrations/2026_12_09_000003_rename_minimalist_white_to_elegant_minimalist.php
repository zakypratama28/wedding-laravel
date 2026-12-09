<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('invitation_themes')
            ->where(fn ($query) => $query->where('slug', 'minimalist-white')->orWhere('template_file', 'minimalist-white'))
            ->update([
                'name' => 'Elegant Minimalist',
                'slug' => 'elegant-minimalist',
                'description' => 'Tema kertas vellum hangat dengan calla lily, wax seal madu, tepi deckle, dan tata letak editorial yang romantis.',
                'category' => 'elegant',
                'thumbnail' => 'themes/elegant-minimalist.jpg',
                'template_file' => 'elegant-minimalist',
            ]);
    }

    public function down(): void
    {
        DB::table('invitation_themes')
            ->where(fn ($query) => $query->where('slug', 'elegant-minimalist')->orWhere('template_file', 'elegant-minimalist'))
            ->update([
                'name' => 'Minimalist White',
                'slug' => 'minimalist-white',
                'description' => 'Desain bersih, tipografi modern kontemporer yang elegan untuk Anda yang menyukai gaya sederhana nan menawan.',
                'category' => 'minimalist',
                'thumbnail' => 'themes/minimalist-white.jpg',
                'template_file' => 'minimalist-white',
            ]);
    }
};
