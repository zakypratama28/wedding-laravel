<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('wedding_invitations', function (Blueprint $table) {
            $table->string('bank_name_2', 100)->nullable()->after('bank_account_name');
            $table->string('bank_account_number_2', 100)->nullable()->after('bank_name_2');
            $table->string('bank_account_name_2', 100)->nullable()->after('bank_account_number_2');
        });

        DB::table('invitation_themes')->where('slug', 'rustic-garden')->update([
            'name' => 'Ivory Elegance',
            'category' => 'islamic',
            'description' => 'Nuansa ivory dan emas dengan tipografi klasik bernuansa Islami, elegan dan tenang untuk hari bahagia Anda.',
            'thumbnail' => 'themes/ivory-elegance.png',
        ]);
    }

    public function down(): void
    {
        DB::table('invitation_themes')->where('slug', 'rustic-garden')->update([
            'name' => 'Rustic Garden',
            'category' => 'rustic',
            'description' => 'Kehangatan nuansa kayu alam, daun eucalyptus, dan sentuhan vintage pedesaan yang menenangkan.',
            'thumbnail' => 'themes/rustic-garden.jpg',
        ]);

        Schema::table('wedding_invitations', function (Blueprint $table) {
            $table->dropColumn([
                'bank_name_2',
                'bank_account_number_2',
                'bank_account_name_2',
            ]);
        });
    }
};
