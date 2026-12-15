<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        $themes = [
            [
                'name' => 'Kayu Manis',
                'slug' => 'kayu-manis',
                'category' => 'rustic',
                'description' => 'Undangan aqiqah hangat bernuansa kraft, daun zaitun, dan terracotta dengan foto polaroid.',
                'thumbnail' => 'themes/aqiqah/kayu-manis.jpg',
                'template_file' => 'kayu-manis',
            ],
            [
                'name' => 'Pinisi Cilik',
                'slug' => 'pinisi-cilik',
                'category' => 'traditional',
                'description' => 'Undangan aqiqah adat Bugis dengan tenun, aksara Lontara, perahu pinisi, marun, dan emas.',
                'thumbnail' => 'themes/aqiqah/pinisi-cilik.jpg',
                'template_file' => 'pinisi-cilik',
            ],
            [
                'name' => 'Kebun Ceria',
                'slug' => 'kebun-ceria',
                'category' => 'fun',
                'description' => 'Undangan aqiqah ceria dengan ilustrasi hewan lucu, awan, matahari, dan warna mustard-teal.',
                'thumbnail' => 'themes/aqiqah/kebun-ceria.jpg',
                'template_file' => 'kebun-ceria',
            ],
        ];

        foreach ($themes as $theme) {
            DB::table('invitation_themes')->updateOrInsert(
                ['slug' => $theme['slug']],
                array_merge($theme, [
                    'event_type' => 'aqiqah',
                    'is_premium' => false,
                    'price' => 0,
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ])
            );
        }
    }

    public function down(): void
    {
        DB::table('invitation_themes')->whereIn('slug', ['kayu-manis', 'pinisi-cilik', 'kebun-ceria'])->delete();
    }
};
