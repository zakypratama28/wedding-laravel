<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('invitation_themes')
            ->where(fn ($query) => $query->where('slug', 'sage-green')->orWhere('template_file', 'sage-green'))
            ->update([
                'name' => 'Olan Krem',
                'slug' => 'olan-krem',
                'description' => 'Tema klasik krem-maroon dengan dedaunan, bingkai bunga, countdown sinematik, dan tata letak dua panel.',
                'category' => 'elegant',
                'thumbnail' => 'themes/olan-krem.jpg',
                'template_file' => 'olan-krem',
            ]);
    }

    public function down(): void
    {
        DB::table('invitation_themes')
            ->where(fn ($query) => $query->where('slug', 'olan-krem')->orWhere('template_file', 'olan-krem'))
            ->update([
                'name' => 'Sage Green',
                'slug' => 'sage-green',
                'description' => 'Warna sage green yang menenangkan dengan sentuhan botani dan tipografi bersih.',
                'category' => 'modern',
                'thumbnail' => 'themes/sage-green.jpg',
                'template_file' => 'sage-green',
            ]);
    }
};
