<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AbsenAdminDropdownTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_absen_pengajuan_renders_spaced_status_and_jenis_dropdowns(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get(route('admin.absen.index', ['tab' => 'pengajuan']));

        $response->assertStatus(200);
        $response->assertSee('Semua Status');
        $response->assertSee('Semua Jenis');
        $response->assertSee('pr-10');
        $response->assertSee('bg-none');
        $response->assertSee('expand_more');
    }
}
