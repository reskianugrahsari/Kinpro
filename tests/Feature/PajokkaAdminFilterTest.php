<?php

namespace Tests\Feature;

use App\Models\MasterPpk;
use App\Models\Pegawai;
use App\Models\Report;
use App\Models\UnitKerja;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PajokkaAdminFilterTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_pajokka_laporan_shows_years_and_spaced_dropdowns(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get(route('admin.pajokka.index', ['tab' => 'laporan']));

        $response->assertStatus(200);
        $currentYear = (int) date('Y');
        $response->assertSee('Tahun ' . $currentYear);
        $response->assertSee('Tahun ' . ($currentYear - 1));
        $response->assertSee('Tahun ' . ($currentYear - 2));
        $response->assertSee('Semua Kota Tujuan');
        $response->assertSee('pr-10');
        $response->assertSee('expand_more');
    }

    public function test_admin_pajokka_laporan_filters_by_tahun(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'pegawai']);
        $unit = UnitKerja::create(['kode' => 'UK-99', 'nama' => 'Bidang Pengujian']);
        $pegawai = Pegawai::create([
            'user_id' => $user->id,
            'nama' => 'Pegawai Uji',
            'nip' => '199001012020011099',
            'jabatan' => 'Staff',
            'unit_kerja_id' => $unit->id,
        ]);
        $ppk = MasterPpk::create([
            'nama' => 'PPK Uji',
            'nip' => '197001011995031099',
            'jabatan' => 'PPK',
        ]);

        Report::create([
            'user_id' => $user->id,
            'pegawai_id' => $pegawai->id,
            'nomor_surat' => 'ST/2025/001',
            'tanggal_berangkat' => '2025-06-10',
            'tanggal_kembali' => '2025-06-12',
            'tujuan' => 'Makassar',
            'maksud_perjalanan' => 'Kegiatan 2025',
            'master_ppk_id' => $ppk->id,
            'status' => 'submitted',
        ]);

        Report::create([
            'user_id' => $user->id,
            'pegawai_id' => $pegawai->id,
            'nomor_surat' => 'ST/2026/002',
            'tanggal_berangkat' => '2026-08-15',
            'tanggal_kembali' => '2026-08-17',
            'tujuan' => 'Jakarta',
            'maksud_perjalanan' => 'Kegiatan 2026',
            'master_ppk_id' => $ppk->id,
            'status' => 'submitted',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.pajokka.index', [
            'tab' => 'laporan',
            'tahun' => '2025',
        ]));

        $response->assertStatus(200);
        $response->assertSee('ST/2025/001');
        $response->assertDontSee('ST/2026/002');
    }
}
