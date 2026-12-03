<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('invitation_themes')->updateOrInsert(
            ['slug' => 'wayang-kencana'],
            [
                'name' => 'Wayang Kencana',
                'category' => 'traditional',
                'description' => 'Nuansa wayang kulit hitam-emas dengan ornamen gunungan, mega mendung, dan animasi yang megah.',
                'thumbnail' => 'themes/wayang-kencana.png',
                'template_file' => 'wayang-kencana',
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
        DB::table('invitation_themes')->where('slug', 'wayang-kencana')->delete();
    }
};
