<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invitation_themes', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('slug', 100)->unique();
            $table->text('description')->nullable();
            $table->string('thumbnail', 255)->nullable();
            $table->string('template_file', 255)->nullable();
            $table->enum('category', ['elegant', 'minimalist', 'rustic', 'modern', 'traditional', 'floral'])->default('modern');
            $table->boolean('is_premium')->default(false);
            $table->boolean('is_active')->default(true);
            $table->decimal('price', 10, 2)->default(0.00);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invitation_themes');
    }
};
