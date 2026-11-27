<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        DB::table('invitation_themes')
            ->where(fn ($query) => $query->whereNull('template_file')->orWhere('template_file', ''))
            ->update(['template_file' => DB::raw('slug')]);
    }

    public function down(): void
    {
        // Mapping template tidak dibalik.
    }
};
