<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('unit_kerja')) {
            return;
        }

        $nameCol = Schema::hasColumn('unit_kerja', 'nama_unit') ? 'nama_unit' : 'nama';
        $hasSingkatan = Schema::hasColumn('unit_kerja', 'singkatan');

        $updateUnit = function (array $payload, callable $matcher) use ($nameCol, $hasSingkatan) {
            if (! $hasSingkatan) {
                unset($payload['singkatan']);
            }
            $query = DB::table('unit_kerja');
            $matcher($query, $nameCol);
            $query->update($payload);
        };

        // 1. Pimpinan (Balai / Kepala Balai Widyanto Hendro Saputro, S.T., M.Si.)
        $updateUnit(
            [$nameCol => 'Pimpinan', 'singkatan' => 'Pimpinan'],
            function ($q, $col) {
                $q->where($col, 'like', '%Balai Pengembangan%')
                    ->orWhere($col, 'Pimpinan');
                if (Schema::hasColumn('unit_kerja', 'kepala_unit')) {
                    $q->orWhere('kepala_unit', 'like', '%Widyanto Hendro Saputro%');
                }
            }
        );

        // 2. Tata Usaha
        $updateUnit(
            [$nameCol => 'Tata Usaha', 'singkatan' => 'Tata Usaha'],
            function ($q, $col) use ($hasSingkatan) {
                $q->where($col, 'like', '%Tata Usaha%');
                if ($hasSingkatan) {
                    $q->orWhere('singkatan', 'like', '%TU%');
                }
            }
        );

        // 3. Penyelenggara
        $updateUnit(
            [$nameCol => 'Penyelenggara', 'singkatan' => 'Penyelenggara'],
            function ($q, $col) use ($hasSingkatan) {
                $q->where($col, 'like', '%Penyelenggara%');
                if ($hasSingkatan) {
                    $q->orWhere('singkatan', 'like', '%Penyelenggara%');
                }
            }
        );

        // Ensure Widyanto Hendro Saputro, S.T., M.Si. belongs to Pimpinan unit
        if (Schema::hasTable('pegawai')) {
            $pimpinanId = DB::table('unit_kerja')->where($nameCol, 'Pimpinan')->value('id');
            if ($pimpinanId) {
                DB::table('pegawai')
                    ->where(function ($q) {
                        $q->where('nama', 'like', '%Widyanto Hendro Saputro%');
                        if (Schema::hasColumn('pegawai', 'nama_lengkap')) {
                            $q->orWhere('nama_lengkap', 'like', '%Widyanto Hendro Saputro%');
                        }
                    })
                    ->update(['unit_kerja_id' => $pimpinanId]);
            }
        }
    }

    public function down(): void
    {
        // Unit name standardization is intentionally preserved on rollback.
    }
};
