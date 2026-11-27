<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guest_wishes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invitation_id')->constrained('wedding_invitations')->onDelete('cascade');
            $table->string('guest_name', 100);
            $table->text('message');
            $table->boolean('is_approved')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guest_wishes');
    }
};
