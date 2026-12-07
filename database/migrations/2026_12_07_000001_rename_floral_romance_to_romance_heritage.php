<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('invitation_themes')
            ->where(fn ($query) => $query
                ->whereIn('slug', ['floral-romance', 'batak-heritage'])
                ->orWhereIn('template_file', ['floral-romance', 'batak-heritage']))
            ->update([
                'name' => 'Romance Heritage',
                'slug' => 'romance-heritage',
                'description' => 'Nuansa warisan Batak maroon dan emas dengan ornamen gorga, bunga mawar, cover foto, countdown, galeri, dan amplop digital.',
                'category' => 'traditional',
                'thumbnail' => 'themes/romance-heritage.jpg',
                'template_file' => 'romance-heritage',
            ]);
    }

    public function down(): void
    {
        DB::table('invitation_themes')
            ->where(fn ($query) => $query
                ->where('slug', 'romance-heritage')
                ->orWhere('template_file', 'romance-heritage'))
            ->update([
                'name' => 'Floral Romance',
                'slug' => 'floral-romance',
                'description' => 'Nuansa bunga pastel romantis ala linkundangan dengan ornamen dedaunan watercolor yang anggun dan menyegarkan.',
                'category' => 'floral',
                'thumbnail' => 'themes/floral-romance.jpg',
                'template_file' => 'floral-romance',
            ]);
    }
};
