<?php

namespace App\Services;

use App\Models\KopSurat;
use App\Models\Report;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

class PdfExportService
{
    public function generate(Report $report): Response
    {
        @set_time_limit(120);

        $report->load(['user', 'ppk', 'schedules', 'attachments', 'expenses']);
        $kop = KopSurat::first();
        $renderer = app(PdfAttachmentRenderer::class);
        $renderedOtherFiles = $renderer->collectOtherAttachmentImagesForPdf($report->attachments);
        $dokumentasiFiles = $renderer->collectDokumentasiImagesForPdf($report->attachments);

        $pdf = Pdf::loadView('reports.pdf-template', compact('report', 'kop', 'renderedOtherFiles', 'dokumentasiFiles'))
            ->setPaper('a4', 'portrait')
            ->setOption(['isRemoteEnabled' => true, 'isHtml5ParserEnabled' => true]);

        $rawNomor = str_replace(['/', '\\'], '_', (string) ($report->nomor_surat_tugas ?: $report->id));
        $safeNomor = preg_replace('/[^A-Za-z0-9_\-.]/', '_', $rawNomor);
        $filename = 'Laporan_Dinas_' . $safeNomor . '.pdf';

        return $pdf->download($filename);
    }
}
