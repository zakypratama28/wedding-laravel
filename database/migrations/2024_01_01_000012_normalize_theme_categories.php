<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        $categories = [
            'elegan'    => 'elegant',
            'minimalis' => 'minimalist',
            'adat'      => 'traditional',
            'islami'    => 'islamic',
        ];

        foreach ($categories as $from => $to) {
            DB::table('invitation_themes')->where('category', $from)->update(['category' => $to]);
        }
    }

    public function down(): void
    {
        // Normalisasi data tidak dibalik agar kategori asli tidak tercampur.
    }
};
