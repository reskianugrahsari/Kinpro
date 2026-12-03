<?php

namespace Tests\Feature;

use App\Models\Pegawai;
use App\Models\Penilaian;
use App\Models\UnitKerja;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UnitFilterPimpinanTest extends TestCase
{
    use RefreshDatabase;

    private function seedThreeUnitsWithEmployees(): array
    {
        $pimpinan = UnitKerja::create(['kode' => 'PIMP', 'nama' => 'Pimpinan']);
        $penyelenggara = UnitKerja::create(['kode' => 'PENY', 'nama' => 'Penyelenggara']);
        $tataUsaha = UnitKerja::create(['kode' => 'TU', 'nama' => 'Tata Usaha']);

        $widyanto = Pegawai::create([
            'nama' => 'Widyanto Hendro Saputro, S.T., M.Si.',
            'nip' => '197406122008121001',
            'jabatan' => 'Kepala Balai',
            'unit_kerja_id' => $pimpinan->id,
        ]);

        $staffTu = Pegawai::create([
            'nama' => 'Staf Tata Usaha',
            'nip' => '199001012020011002',
            'jabatan' => 'Analis SDM',
            'unit_kerja_id' => $tataUsaha->id,
        ]);

        $staffPenyelenggara = Pegawai::create([
            'nama' => 'Staf Penyelenggara',
            'nip' => '199001012020011003',
            'jabatan' => 'Widyaswara',
            'unit_kerja_id' => $penyelenggara->id,
        ]);

        Penilaian::create([
            'pegawai_id' => $widyanto->id,
            'bulan' => 'Oktober',
            'tahun' => 2026,
            'nilai_kedisiplinan' => 95,
            'kinerja' => 95,
            'sikap' => 95,
            'kepemimpinan' => 95,
            'loyalitas' => 95,
            'it' => 95,
            'rata_rata' => 95,
        ]);

        Penilaian::create([
            'pegawai_id' => $staffTu->id,
            'bulan' => 'Oktober',
            'tahun' => 2026,
            'nilai_kedisiplinan' => 85,
            'kinerja' => 85,
            'sikap' => 85,
            'kepemimpinan' => 85,
            'loyalitas' => 85,
            'it' => 85,
            'rata_rata' => 85,
        ]);

        return compact('pimpinan', 'tataUsaha', 'penyelenggara', 'widyanto', 'staffTu', 'staffPenyelenggara');
    }

    public function test_unit_kerja_filter_options_are_ordered_pimpinan_tata_usaha_penyelenggara(): void
    {
        $this->seedThreeUnitsWithEmployees();

        $names = UnitKerja::filterOptions()->pluck('nama')->all();

        $this->assertSame(['Pimpinan', 'Tata Usaha', 'Penyelenggara'], $names);
    }

    public function test_all_unit_filter_menus_show_pimpinan_and_filter_widyanto(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $data = $this->seedThreeUnitsWithEmployees();
        $pimpinanId = $data['pimpinan']->id;

        // 1. Dashboard
        $dash = $this->actingAs($admin)->get(route('dashboard', ['unit_kerja_id' => $pimpinanId]));
        $dash->assertStatus(200);
        $dash->assertSeeInOrder(['Pimpinan', 'Tata Usaha', 'Penyelenggara']);
        $dash->assertSee('Widyanto Hendro Saputro, S.T., M.Si.');
        $dash->assertDontSee('Staf Tata Usaha');

        // 2. Data Pegawai
        $peg = $this->actingAs($admin)->get(route('admin.pegawai.index', ['unit_kerja_id' => $pimpinanId]));
        $peg->assertStatus(200);
        $peg->assertSeeInOrder(['Pimpinan', 'Tata Usaha', 'Penyelenggara']);
        $peg->assertSee('Widyanto Hendro Saputro, S.T., M.Si.');
        $peg->assertDontSee('Staf Tata Usaha');

        // 3. Penilaian Kinerja
        $pen = $this->actingAs($admin)->get(route('penilaian.index', ['unit_kerja_id' => $pimpinanId]));
        $pen->assertStatus(200);
        $pen->assertSeeInOrder(['Pimpinan', 'Tata Usaha', 'Penyelenggara']);
        $pen->assertSee('Widyanto Hendro Saputro, S.T., M.Si.');
        $pen->assertDontSee('Staf Tata Usaha');

        // 4. Rating Pegawai
        $rat = $this->actingAs($admin)->get(route('rating.index', ['unit_id' => $pimpinanId]));
        $rat->assertStatus(200);
        $rat->assertSeeInOrder(['Pimpinan', 'Tata Usaha', 'Penyelenggara']);
        $rat->assertSee('Widyanto Hendro Saputro, S.T., M.Si.');
        $rat->assertDontSee('Staf Tata Usaha');
    }
}
