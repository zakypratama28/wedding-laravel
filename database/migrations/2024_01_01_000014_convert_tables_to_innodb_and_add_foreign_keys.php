<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        $this->cleanOrphans();

        foreach (['roles', 'users', 'invitation_themes', 'wedding_invitations', 'guests', 'guest_wishes', 'activity_logs', 'migrations'] as $table) {
            $engine = DB::table('information_schema.TABLES')
                ->where('TABLE_SCHEMA', DB::getDatabaseName())
                ->where('TABLE_NAME', $table)
                ->value('ENGINE');

            if ($engine && strcasecmp($engine, 'InnoDB') !== 0) {
                DB::statement("ALTER TABLE `{$table}` ENGINE=InnoDB");
            }
        }

        $this->addForeign('users', 'role_id', 'roles', 'set null');
        $this->addForeign('wedding_invitations', 'user_id', 'users', 'cascade');
        $this->addForeign('wedding_invitations', 'theme_id', 'invitation_themes', 'set null');
        $this->addForeign('guests', 'invitation_id', 'wedding_invitations', 'cascade');
        $this->addForeign('guest_wishes', 'invitation_id', 'wedding_invitations', 'cascade');
        $this->addForeign('activity_logs', 'user_id', 'users', 'set null');
    }

    public function down(): void
    {
        // Konversi engine dan foreign key sengaja tidak dibalik.
    }

    private function cleanOrphans(): void
    {
        DB::table('wedding_invitations')
            ->whereNotIn('user_id', DB::table('users')->select('id'))
            ->delete();

        DB::table('guests')
            ->whereNotIn('invitation_id', DB::table('wedding_invitations')->select('id'))
            ->delete();

        DB::table('guest_wishes')
            ->whereNotIn('invitation_id', DB::table('wedding_invitations')->select('id'))
            ->delete();

        DB::table('users')
            ->whereNotNull('role_id')
            ->whereNotIn('role_id', DB::table('roles')->select('id'))
            ->update(['role_id' => null]);

        DB::table('wedding_invitations')
            ->whereNotNull('theme_id')
            ->whereNotIn('theme_id', DB::table('invitation_themes')->select('id'))
            ->update(['theme_id' => null]);

        DB::table('activity_logs')
            ->whereNotNull('user_id')
            ->whereNotIn('user_id', DB::table('users')->select('id'))
            ->update(['user_id' => null]);
    }

    private function addForeign(string $table, string $column, string $refTable, string $onDelete): void
    {
        $name = "{$table}_{$column}_foreign";

        $exists = DB::table('information_schema.REFERENTIAL_CONSTRAINTS')
            ->where('CONSTRAINT_SCHEMA', DB::getDatabaseName())
            ->where('TABLE_NAME', $table)
            ->where('CONSTRAINT_NAME', $name)
            ->exists();

        if ($exists) {
            return;
        }

        DB::statement(
            "ALTER TABLE `{$table}` ADD CONSTRAINT `{$name}` ".
            "FOREIGN KEY (`{$column}`) REFERENCES `{$refTable}` (`id`) ON DELETE ".strtoupper($onDelete)
        );
    }
};
