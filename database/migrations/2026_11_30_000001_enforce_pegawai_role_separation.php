<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('pegawai') && Schema::hasTable('users')) {
            if (DB::getDriverName() === 'mysql') {
                if (Schema::hasColumn('users', 'role')) {
                    DB::statement("ALTER TABLE users MODIFY COLUMN role VARCHAR(50) NOT NULL DEFAULT 'pegawai'");
                }
                if (Schema::hasColumn('pegawai', 'role')) {
                    DB::statement("ALTER TABLE pegawai MODIFY COLUMN role VARCHAR(50) NULL DEFAULT 'pegawai'");
                }
            }

            $pegawaiUserIds = DB::table('pegawai')
                ->whereNotNull('user_id')
                ->pluck('user_id')
                ->all();

            if (! empty($pegawaiUserIds)) {
                DB::table('users')
                    ->whereIn('id', $pegawaiUserIds)
                    ->update(['role' => 'pegawai']);
            }

            if (Schema::hasColumn('pegawai', 'role')) {
                DB::table('pegawai')->update(['role' => 'pegawai']);
            }
        }
    }

    public function down(): void
    {
        // Role normalization is intentionally non-destructive on rollback.
    }
};
