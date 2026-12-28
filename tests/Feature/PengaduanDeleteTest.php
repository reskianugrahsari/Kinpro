<?php

namespace Tests\Feature;

use App\Models\Pegawai;
use App\Models\Pengaduan;
use App\Models\UnitKerja;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PengaduanDeleteTest extends TestCase
{
    use RefreshDatabase;

    public function test_pegawai_sees_delete_button_and_can_delete_pending_own_pengaduan(): void
    {
        $unitKerja = UnitKerja::create(['nama' => 'Bagian Umum', 'kode' => 'BG_UMUM']);
        $user = User::factory()->create(['role' => 'pegawai']);
        $pegawai = Pegawai::create([
            'user_id' => $user->id,
            'nip' => '199001012015011001',
            'nama' => 'Pegawai Pengadu',
            'unit_kerja_id' => $unitKerja->id,
        ]);

        $pengaduan = Pengaduan::create([
            'pegawai_id' => $pegawai->id,
            'jenis_laporan' => 'Kendala Absensi',
            'tanggal_kejadian' => '2026-12-07',
            'keterangan' => 'Mesin fingerprint tidak merespons',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($user)->get(route('pengaduan.index'));
        $response->assertStatus(200);
        $response->assertSee('Hapus Pengaduan');
        $response->assertSee(route('pengaduan.destroy', $pengaduan));

        $this->actingAs($user)
            ->delete(route('pengaduan.destroy', $pengaduan))
            ->assertRedirect(route('pengaduan.index'));

        $this->assertDatabaseMissing('pengaduan', ['id' => $pengaduan->id]);
    }

    public function test_pegawai_cannot_delete_non_pending_pengaduan_but_admin_can(): void
    {
        $unitKerja = UnitKerja::create(['nama' => 'Bagian Umum', 'kode' => 'BG_UMUM']);
        $user = User::factory()->create(['role' => 'pegawai']);
        $admin = User::factory()->create(['role' => 'admin']);
        $pegawai = Pegawai::create([
            'user_id' => $user->id,
            'nip' => '199001012015011002',
            'nama' => 'Pegawai Pengadu 2',
            'unit_kerja_id' => $unitKerja->id,
        ]);

        $pengaduan = Pengaduan::create([
            'pegawai_id' => $pegawai->id,
            'jenis_laporan' => 'Kendala Absensi',
            'tanggal_kejadian' => '2026-12-07',
            'keterangan' => 'Sudah disetujui',
            'status' => 'approved',
        ]);

        $this->actingAs($user)
            ->delete(route('pengaduan.destroy', $pengaduan))
            ->assertStatus(403);

        $this->assertDatabaseHas('pengaduan', ['id' => $pengaduan->id]);

        $this->actingAs($admin)
            ->delete(route('pengaduan.destroy', $pengaduan))
            ->assertRedirect(route('pengaduan.index'));

        $this->assertDatabaseMissing('pengaduan', ['id' => $pengaduan->id]);
    }
}
