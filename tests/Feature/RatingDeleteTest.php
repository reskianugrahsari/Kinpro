<?php

namespace Tests\Feature;

use App\Models\Pegawai;
use App\Models\RatingKomentar;
use App\Models\UnitKerja;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RatingDeleteTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_sees_delete_action_and_can_delete_own_rating(): void
    {
        $unitKerja = UnitKerja::create(['nama' => 'Bagian Umum', 'kode' => 'BG_UMUM']);
        $pegawaiUser = User::factory()->create(['role' => 'pegawai']);
        $penilai = User::factory()->create(['role' => 'pegawai']);

        $pegawai = Pegawai::create([
            'user_id' => $pegawaiUser->id,
            'nip' => '199001012015011001',
            'nama' => 'Pegawai Dinilai',
            'unit_kerja_id' => $unitKerja->id,
        ]);

        $rating = RatingKomentar::create([
            'pegawai_id' => $pegawai->id,
            'penilai_id' => $penilai->id,
            'rating' => 5,
            'komentar' => 'Sangat membantu dalam pekerjaan',
        ]);

        $indexResponse = $this->actingAs($penilai)->get(route('rating.index'));
        $indexResponse->assertStatus(200);
        $indexResponse->assertSee('Hapus Rating Saya');
        $indexResponse->assertSee(route('rating.destroy', $rating));

        $deleteResponse = $this->actingAs($penilai)->delete(route('rating.destroy', $rating));
        $deleteResponse->assertRedirect();
        $this->assertDatabaseMissing('rating_komentar', ['id' => $rating->id]);
    }

    public function test_other_pegawai_cannot_delete_someone_elses_rating_but_admin_can(): void
    {
        $unitKerja = UnitKerja::create(['nama' => 'Bagian Umum', 'kode' => 'BG_UMUM']);
        $pegawaiUser = User::factory()->create(['role' => 'pegawai']);
        $penilai = User::factory()->create(['role' => 'pegawai']);
        $otherUser = User::factory()->create(['role' => 'pegawai']);
        $admin = User::factory()->create(['role' => 'admin']);

        $pegawai = Pegawai::create([
            'user_id' => $pegawaiUser->id,
            'nip' => '199001012015011002',
            'nama' => 'Pegawai Lain',
            'unit_kerja_id' => $unitKerja->id,
        ]);

        $rating = RatingKomentar::create([
            'pegawai_id' => $pegawai->id,
            'penilai_id' => $penilai->id,
            'rating' => 4,
            'komentar' => 'Kerjasama baik',
        ]);

        $this->actingAs($otherUser)
            ->delete(route('rating.destroy', $rating))
            ->assertStatus(403);

        $this->assertDatabaseHas('rating_komentar', ['id' => $rating->id]);

        $this->actingAs($admin)
            ->delete(route('rating.destroy', $rating))
            ->assertRedirect();

        $this->assertDatabaseMissing('rating_komentar', ['id' => $rating->id]);
    }
}
