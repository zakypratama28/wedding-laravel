<?php

use App\Models\WeddingInvitation;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('invitation_themes', 'event_type')) {
            Schema::table('invitation_themes', function (Blueprint $table) {
                $table->string('event_type', 20)->default('wedding')->after('category')->index();
            });
        }

        if (! Schema::hasTable('aqiqah_invitations')) {
            Schema::create('aqiqah_invitations', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
                $table->foreignId('theme_id')->nullable()->constrained('invitation_themes')->onDelete('set null');
                $table->string('invitation_code', 50)->unique()->nullable();
                $table->string('baby_name', 100);
                $table->string('baby_nickname', 100)->nullable();
                $table->string('baby_gender', 1)->nullable();
                $table->unsignedTinyInteger('child_order')->nullable();
                $table->date('baby_birth_date')->nullable();
                $table->string('baby_birth_place', 100)->nullable();
                $table->string('father_name', 100)->nullable();
                $table->string('mother_name', 100)->nullable();
                $table->string('event_title', 100)->default('Tasyakuran Aqiqah');
                $table->date('event_date')->nullable();
                $table->time('event_time')->nullable();
                $table->string('venue_name', 255)->nullable();
                $table->text('venue_address')->nullable();
                $table->text('venue_map_link')->nullable();
                $table->text('opening_quote')->nullable();
                $table->text('name_meaning')->nullable();
                $table->text('parents_message')->nullable();
                $table->text('event_notes')->nullable();
                $table->string('cover_photo', 255)->nullable();
                $table->string('baby_photo', 255)->nullable();
                $table->json('gallery_photos')->nullable();
                $table->string('custom_music', 255)->nullable();
                $table->string('bank_name', 100)->nullable();
                $table->string('bank_account_number', 100)->nullable();
                $table->string('bank_account_name', 100)->nullable();
                $table->enum('status', ['draft', 'published', 'expired'])->default('draft');
                $table->unsignedInteger('views_count')->default(0);
                $table->timestamps();
            });
        }

        foreach (['guests', 'guest_wishes'] as $tableName) {
            if (! Schema::hasColumn($tableName, 'invitable_type')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->string('invitable_type', 150)->nullable();
                    $table->unsignedBigInteger('invitable_id')->nullable();
                    $table->index(['invitable_type', 'invitable_id']);
                });
            }

            DB::table($tableName)
                ->whereNull('invitable_type')
                ->whereNotNull('invitation_id')
                ->update([
                    'invitable_type' => WeddingInvitation::class,
                    'invitable_id' => DB::raw('invitation_id'),
                ]);

            if (DB::getDriverName() === 'mysql') {
                $fk = "{$tableName}_invitation_id_foreign";
                $fkExists = DB::table('information_schema.REFERENTIAL_CONSTRAINTS')
                    ->where('CONSTRAINT_SCHEMA', DB::getDatabaseName())
                    ->where('TABLE_NAME', $tableName)
                    ->where('CONSTRAINT_NAME', $fk)
                    ->exists();

                if ($fkExists) {
                    DB::statement("ALTER TABLE `{$tableName}` DROP FOREIGN KEY `{$fk}`");
                }

                DB::statement("ALTER TABLE `{$tableName}` MODIFY `invitation_id` BIGINT UNSIGNED NULL");

                if ($fkExists) {
                    DB::statement("ALTER TABLE `{$tableName}` ADD CONSTRAINT `{$fk}` FOREIGN KEY (`invitation_id`) REFERENCES `wedding_invitations` (`id`) ON DELETE CASCADE");
                }
            } else {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->unsignedBigInteger('invitation_id')->nullable()->change();
                });
            }
        }

        $now = now();

        $themes = [
            [
                'name' => 'Taman Surga',
                'slug' => 'taman-surga',
                'category' => 'islamic',
                'description' => 'Undangan aqiqah bernuansa botani Islami, krem, hijau zamrud, dan emas dengan bingkai mihrab.',
                'thumbnail' => 'themes/aqiqah/taman-surga.jpg',
                'template_file' => 'taman-surga',
            ],
            [
                'name' => 'Bintang Kecil',
                'slug' => 'bintang-kecil',
                'category' => 'modern',
                'description' => 'Undangan aqiqah bernuansa langit malam, bulan sabit, bintang berkelip, dan emas lembut.',
                'thumbnail' => 'themes/aqiqah/bintang-kecil.jpg',
                'template_file' => 'bintang-kecil',
            ],
            [
                'name' => 'Awan Manis',
                'slug' => 'awan-manis',
                'category' => 'fun',
                'description' => 'Undangan aqiqah pastel dengan awan, balon, kartu membulat, dan foto polaroid yang ceria lembut.',
                'thumbnail' => 'themes/aqiqah/awan-manis.jpg',
                'template_file' => 'awan-manis',
            ],
            [
                'name' => 'Batik Cilik',
                'slug' => 'batik-cilik',
                'category' => 'traditional',
                'description' => 'Undangan aqiqah adat Jawa dengan sogan, emas kraton, batik, gunungan, dan aksara Jawa.',
                'thumbnail' => 'themes/aqiqah/batik-cilik.jpg',
                'template_file' => 'batik-cilik',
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
        DB::table('invitation_themes')->whereIn('slug', ['taman-surga', 'bintang-kecil', 'awan-manis', 'batik-cilik'])->delete();

        Schema::dropIfExists('aqiqah_invitations');

        if (Schema::hasColumn('invitation_themes', 'event_type')) {
            Schema::table('invitation_themes', function (Blueprint $table) {
                $table->dropColumn('event_type');
            });
        }
    }
};
