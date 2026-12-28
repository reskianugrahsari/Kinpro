<?php

namespace Tests\Feature;

use App\Models\MasterPpk;
use App\Models\Report;
use App\Models\User;
use App\Services\PdfAttachmentRenderer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportPdfExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_download_report_pdf(): void
    {
        $user = User::factory()->create(['role' => 'pegawai']);
        $ppk = MasterPpk::create([
            'nama' => 'Wahyuni A, ST, MT',
            'nip' => '198001012005012001',
            'jabatan' => 'PPK',
        ]);

        $report = Report::create([
            'user_id' => $user->id,
            'ppk_id' => $ppk->id,
            'nomor_surat_tugas' => 'KP0801/B/Bpkpu8/2026/40',
            'tanggal_surat_tugas' => '2026-11-16',
            'tgl_mulai_dinas' => '2026-11-19',
            'tgl_selesai_dinas' => '2026-11-21',
            'tanggal_sppd' => '2026-11-23',
            'kota_tujuan' => 'Jakarta Selatan',
            'isi_pointer' => 'Koordinasi Kinerja',
            'status' => 'disetujui',
        ]);

        $response = $this->actingAs($user)
            ->get(route('reports.export.pdf', $report));

        $response->assertStatus(200);
        $this->assertStringContainsString('application/pdf', (string) $response->headers->get('content-type'));
        $this->assertStringContainsString(
            'Laporan_Dinas_KP0801_B_Bpkpu8_2026_40.pdf',
            (string) $response->headers->get('content-disposition')
        );
        $this->assertStringStartsWith('%PDF-', $response->getContent());
    }

    public function test_authenticated_user_can_download_report_docx(): void
    {
        $user = User::factory()->create(['role' => 'pegawai']);
        $ppk = MasterPpk::create([
            'nama' => 'Wahyuni A, ST, MT',
            'nip' => '198001012005012001',
            'jabatan' => 'PPK',
        ]);

        $report = Report::create([
            'user_id' => $user->id,
            'ppk_id' => $ppk->id,
            'nomor_surat_tugas' => 'KP0801/B/Bpkpu8/2026/41',
            'tanggal_surat_tugas' => '2026-11-16',
            'tgl_mulai_dinas' => '2026-11-19',
            'tgl_selesai_dinas' => '2026-11-21',
            'tanggal_sppd' => '2026-11-23',
            'kota_tujuan' => 'Makassar',
            'isi_pointer' => 'Koordinasi Kinerja',
            'status' => 'disetujui',
        ]);

        $response = $this->actingAs($user)
            ->get(route('reports.export.docx', $report));

        $response->assertStatus(200);
        $this->assertStringContainsString('.docx', (string) $response->headers->get('content-disposition'));
        $this->assertStringStartsWith('PK', $response->baseResponse->getFile()->getContent());
    }

    public function test_png_attachment_is_converted_to_cached_jpeg_for_pdf(): void
    {
        if (! extension_loaded('gd')) {
            $this->markTestSkipped('GD extension is required.');
        }

        $tmpPng = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'kinpro_test_' . uniqid() . '.png';
        $img = imagecreatetruecolor(100, 100);
        imagealphablending($img, false);
        imagesavealpha($img, true);
        imagepng($img, $tmpPng);
        imagedestroy($img);

        try {
            $renderer = app(PdfAttachmentRenderer::class);
            $optimized = $renderer->optimizeImageForPdf($tmpPng);

            $this->assertFileExists($optimized);
            $this->assertSame('jpg', strtolower(pathinfo($optimized, PATHINFO_EXTENSION)));

            if (is_file($optimized) && $optimized !== $tmpPng) {
                @unlink($optimized);
            }
        } finally {
            @unlink($tmpPng);
        }
    }
}
