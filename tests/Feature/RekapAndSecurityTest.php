<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\ActivityLog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RekapAndSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_rekap_page_can_be_rendered_for_authenticated_users(): void
    {
        $user = User::factory()->create([
            'role' => 'admin',
        ]);

        $pegawai = \App\Models\Pegawai::create([
            'nama' => 'Test Pegawai',
            'nip' => '199001012020011001',
        ]);

        \App\Models\Penilaian::create([
            'pegawai_id' => $pegawai->id,
            'bulan' => 'Oktober',
            'tahun' => 2026,
            'nilai_kedisiplinan' => 90,
            'kinerja' => 85,
            'sikap' => 88,
            'kepemimpinan' => 80,
            'loyalitas' => 90,
            'it' => 85,
            'rata_rata' => 86.33,
        ]);

        $response = $this->actingAs($user)->get(route('rekap.index'));

        $response->assertStatus(200);
        $response->assertSee('Rekap & Statistik Gabungan', false);
    }

    public function test_rekap_export_csv_can_be_downloaded(): void
    {
        $user = User::factory()->create([
            'role' => 'admin',
        ]);

        $response = $this->actingAs($user)->get(route('rekap.export', 'csv'));

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $user->id,
            'action' => 'export',
        ]);
    }

    public function test_rekap_export_pdf_and_excel_can_be_downloaded(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $pdfResponse = $this->actingAs($admin)->get(route('rekap.export', 'pdf'));
        $pdfResponse->assertStatus(200);
        $pdfResponse->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringContainsString('.pdf', (string) $pdfResponse->headers->get('Content-Disposition'));
        $this->assertStringStartsWith('%PDF-', $pdfResponse->getContent());

        $excelResponse = $this->actingAs($admin)->get(route('rekap.export', 'excel'));
        $excelResponse->assertStatus(200);
        $excelResponse->assertHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $this->assertStringContainsString('.xlsx', (string) $excelResponse->headers->get('Content-Disposition'));
        $this->assertStringStartsWith('PK', $excelResponse->getContent());
    }

    public function test_activity_log_records_login_and_logout(): void
    {
        $user = User::factory()->create([
            'password' => bcrypt('password123'),
        ]);

        $loginResponse = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password123',
        ]);

        $loginResponse->assertRedirect(route('dashboard', absolute: false));
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $user->id,
            'action' => 'login',
        ]);

        $logoutResponse = $this->actingAs($user)->post('/logout');
        $logoutResponse->assertRedirect('/');
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $user->id,
            'action' => 'logout',
        ]);
    }

    public function test_security_headers_are_present_in_response(): void
    {
        $response = $this->get('/');

        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('X-XSS-Protection', '1; mode=block');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->assertHeader('Permissions-Policy', 'camera=(self), microphone=(), geolocation=()');
    }

    public function test_pegawai_cannot_access_admin_rekap_or_master_data_routes(): void
    {
        $pegawai = User::factory()->create(['role' => 'pegawai']);

        $this->actingAs($pegawai)->get(route('rekap.index'))->assertStatus(403);
        $this->actingAs($pegawai)->get(route('rekap.export', 'excel'))->assertStatus(200);
        $this->actingAs($pegawai)->get(route('admin.unit-kerja.index'))->assertStatus(403);
        $this->actingAs($pegawai)->get(route('admin.master-ppk.index'))->assertStatus(403);
    }

    public function test_rekap_total_biaya_dinas_starts_from_zero_and_tracks_reports(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $initial = $this->actingAs($admin)->get(route('rekap.index'));
        $initial->assertStatus(200);
        $initial->assertSee('Rp 0');

        $report = \App\Models\Report::create([
            'user_id' => $admin->id,
            'status' => 'submitted',
        ]);

        \App\Models\ReportExpense::create([
            'report_id' => $report->id,
            'expense_type' => 'Tiket Pesawat',
            'amount' => 750000,
            'nominal' => 750000,
            'payment_method' => 'kkp',
        ]);

        $withExpense = $this->actingAs($admin)->get(route('rekap.index'));
        $withExpense->assertStatus(200);
        $withExpense->assertSee('Rp 750.000');

        $this->actingAs($admin)->delete(route('pajokka.destroy', $report));

        $afterDelete = $this->actingAs($admin)->get(route('rekap.index'));
        $afterDelete->assertStatus(200);
        $afterDelete->assertSee('Rp 0');
    }
}
