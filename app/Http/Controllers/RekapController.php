<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Izin;
use App\Models\KopSurat;
use App\Models\Pegawai;
use App\Models\Pengaduan;
use App\Models\PengajuanAbsen;
use App\Models\Penilaian;
use App\Models\Report;
use App\Models\ReportExpense;
use App\Models\UnitKerja;
use App\Services\RekapExcelExportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class RekapController extends Controller
{
    public function index(Request $request)
    {
        abort_if(! auth()->user()?->isAdmin(), 403, 'Halaman ini khusus untuk Administrator.');

        return view('rekap.index', $this->buildRekapData($request));
    }

    public function export(Request $request, string $type)
    {
        $format = strtolower(trim($type));
        ActivityLog::record('export', 'Mengunduh rekap dan statistik gabungan (' . strtoupper($format) . ')');

        $data = $this->buildRekapData($request);
        $dateStamp = date('Y-m-d');

        if ($format === 'pdf') {
            $data['kop'] = KopSurat::first();
            $pdf = Pdf::loadView('rekap.pdf', $data)
                ->setPaper('a4', 'portrait')
                ->setOption(['isRemoteEnabled' => true, 'isHtml5ParserEnabled' => true]);

            return $pdf->download("rekap-kinpro-{$dateStamp}.pdf");
        }

        if (in_array($format, ['excel', 'xls', 'xlsx'], true)) {
            $filename = "rekap-kinpro-{$dateStamp}.xlsx";
            $xlsxBinary = app(RekapExcelExportService::class)->generate($data);
            $headers = [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'Content-Disposition' => "attachment; filename=\"{$filename}\"",
                'Pragma' => 'no-cache',
                'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
                'Expires' => '0',
            ];

            return response($xlsxBinary, 200, $headers);
        }

        $filename = "rekap-kinpro-{$dateStamp}.csv";
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        return response()->stream(function () use ($data) {
            $handle = fopen('php://output', 'w');

            // UTF-8 BOM
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            // Header Summary
            fputcsv($handle, ['Kategori / Modul', 'Total Data', 'Keterangan']);
            fputcsv($handle, ['Pegawai Terdaftar', $data['totalPegawai'], 'Aktif di Balai Wil. VIII']);
            fputcsv($handle, [
                'Penilaian Kinerja',
                $data['totalPenilaian'],
                $data['totalPenilaian'] > 0 ? 'Rata-rata: ' . $data['avgPenilaian'] : 'Belum ada data penilaian',
            ]);
            fputcsv($handle, ['Pengajuan Izin / Cuti', $data['totalIzin'], 'Izin & Cuti Pegawai']);
            fputcsv($handle, ['Pengajuan Lupa Absen', $data['totalAbsen'], 'Don\'t Forget Module']);
            fputcsv($handle, ['Pengaduan Masyarakat/Internal', $data['totalPengaduan'], 'WBS & Pengaduan']);
            fputcsv($handle, [
                'Perjalanan Dinas (Pajokka)',
                $data['totalReports'],
                'Total Biaya: Rp ' . number_format($data['totalBiaya'], 0, ',', '.'),
            ]);

            fputcsv($handle, []);
            fputcsv($handle, ['--- DAFTAR PEGAWAI PER UNIT KERJA ---']);
            fputcsv($handle, ['No', 'Unit Kerja', 'Jumlah Pegawai']);

            foreach ($data['pegawaiPerUnit'] as $idx => $unit) {
                fputcsv($handle, [$idx + 1, $unit->nama, $unit->pegawai_count]);
            }

            fclose($handle);
        }, 200, $headers);
    }

    /**
     * Collect shared summary statistics for the rekap dashboard and exports.
     */
    private function buildRekapData(Request $request): array
    {
        $tahun = $request->get('tahun', date('Y'));

        $totalPegawai = Pegawai::count();
        $pegawaiPerUnit = UnitKerja::withCount('pegawai')->get();

        $totalPenilaian = class_exists(Penilaian::class) ? Penilaian::count() : 0;
        $avgPenilaian = $totalPenilaian > 0
            ? round(Penilaian::avg('rata_rata') ?? 0, 1)
            : 0;

        $totalIzin = class_exists(Izin::class) ? Izin::count() : 0;
        $izinPending = class_exists(Izin::class) ? Izin::where('status', 'pending')->count() : 0;
        $izinApproved = class_exists(Izin::class) ? Izin::whereIn('status', ['approved', 'disetujui'])->count() : 0;

        $totalAbsen = class_exists(PengajuanAbsen::class) ? PengajuanAbsen::count() : 0;
        $absenPending = class_exists(PengajuanAbsen::class) ? PengajuanAbsen::where('status', 'pending')->count() : 0;

        $totalPengaduan = class_exists(Pengaduan::class) ? Pengaduan::count() : 0;
        $pengaduanPending = class_exists(Pengaduan::class) ? Pengaduan::where('status', 'pending')->count() : 0;

        $totalReports = class_exists(Report::class) ? Report::count() : 0;
        $reportsApproved = class_exists(Report::class) ? Report::whereIn('status', ['approved', 'disetujui'])->count() : 0;

        $totalBiaya = 0;
        if (class_exists(ReportExpense::class)) {
            $expenseCol = collect(['amount', 'nominal', 'jumlah'])
                ->first(fn (string $col) => Schema::hasColumn('report_expenses', $col));

            if ($expenseCol) {
                $totalBiaya = (float) ReportExpense::whereHas('report')->sum($expenseCol);
            }
        }

        return compact(
            'tahun',
            'totalPegawai',
            'pegawaiPerUnit',
            'totalPenilaian',
            'avgPenilaian',
            'totalIzin',
            'izinPending',
            'izinApproved',
            'totalAbsen',
            'absenPending',
            'totalPengaduan',
            'pengaduanPending',
            'totalReports',
            'reportsApproved',
            'totalBiaya'
        );
    }
}
