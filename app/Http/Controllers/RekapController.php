<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\UnitKerja;
use App\Models\Penilaian;
use App\Models\Izin;
use App\Models\Pengaduan;
use App\Models\PengajuanAbsen;
use App\Models\Report;
use App\Models\ReportExpense;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RekapController extends Controller
{
    public function index(Request $request)
    {
        abort_if(! auth()->user()?->isAdmin(), 403, 'Halaman ini khusus untuk Administrator.');
        $tahun = $request->get('tahun', date('Y'));

        // Statistik Pegawai
        $totalPegawai = Pegawai::count();
        $pegawaiPerUnit = UnitKerja::withCount('pegawai')->get();

        // Statistik Penilaian
        $totalPenilaian = class_exists(Penilaian::class) ? Penilaian::count() : 0;
        $avgPenilaian = class_exists(Penilaian::class) && Penilaian::count() > 0 
            ? round(Penilaian::avg('rata_rata') ?? 0, 1) 
            : 0;

        // Statistik Izin & Cuti
        $totalIzin = class_exists(Izin::class) ? Izin::count() : 0;
        $izinPending = class_exists(Izin::class) ? Izin::where('status', 'pending')->count() : 4;
        $izinApproved = class_exists(Izin::class) ? Izin::where('status', 'disetujui')->count() : 0;

        // Statistik Lupa Absen
        $totalAbsen = class_exists(PengajuanAbsen::class) ? PengajuanAbsen::count() : 0;
        $absenPending = class_exists(PengajuanAbsen::class) ? PengajuanAbsen::where('status', 'pending')->count() : 0;

        // Statistik Pengaduan
        $totalPengaduan = class_exists(Pengaduan::class) ? Pengaduan::count() : 0;
        $pengaduanPending = class_exists(Pengaduan::class) ? Pengaduan::where('status', 'pending')->count() : 10;

        // Statistik Perjalanan Dinas (Pajokka)
        $totalReports = class_exists(Report::class) ? Report::count() : 0;
        $reportsApproved = class_exists(Report::class) ? Report::where('status', 'approved')->count() : 0;
        $totalBiaya = 0;
        if (class_exists(ReportExpense::class)) {
            if (\Illuminate\Support\Facades\Schema::hasColumn('report_expenses', 'jumlah')) {
                $totalBiaya = (float) ReportExpense::sum('jumlah');
            } elseif (\Illuminate\Support\Facades\Schema::hasColumn('report_expenses', 'nominal')) {
                $totalBiaya = (float) ReportExpense::sum('nominal');
            }
        }

        return view('rekap.index', compact(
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
        ));
    }

    public function export(Request $request, string $type)
    {
        abort_if(! auth()->user()?->isAdmin(), 403, 'Halaman ini khusus untuk Administrator.');
        ActivityLog::record('export', 'Mengunduh rekap dan statistik gabungan (' . strtoupper($type) . ')');

        $filename = "rekap-kinpro-" . date('Y-m-d') . ".csv";

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        return response()->stream(function () {
            $handle = fopen('php://output', 'w');
            
            // UTF-8 BOM
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

            // Header Summary
            fputcsv($handle, ['Kategori / Modul', 'Total Data', 'Keterangan']);
            fputcsv($handle, ['Pegawai Terdaftar', Pegawai::count(), 'Aktif di Balai Wil. VIII']);
            $penilaianCountExport = class_exists(Penilaian::class) ? Penilaian::count() : 0;
            $penilaianAvgExport = $penilaianCountExport > 0 ? round(Penilaian::avg('rata_rata') ?? 0, 1) : 0;
            fputcsv($handle, ['Penilaian Kinerja', $penilaianCountExport, $penilaianCountExport > 0 ? 'Rata-rata: ' . $penilaianAvgExport : 'Belum ada data penilaian']);
            fputcsv($handle, ['Pengajuan Izin / Cuti', class_exists(Izin::class) ? Izin::count() : 0, 'Izin & Cuti Pegawai']);
            fputcsv($handle, ['Pengajuan Lupa Absen', class_exists(PengajuanAbsen::class) ? PengajuanAbsen::count() : 0, 'Don\'t Forget Module']);
            fputcsv($handle, ['Pengaduan Masyarakat/Internal', class_exists(Pengaduan::class) ? Pengaduan::count() : 0, 'WBS & Pengaduan']);
            $totalBiayaExport = 0;
            if (class_exists(ReportExpense::class)) {
                if (\Illuminate\Support\Facades\Schema::hasColumn('report_expenses', 'jumlah')) {
                    $totalBiayaExport = (float) ReportExpense::sum('jumlah');
                } elseif (\Illuminate\Support\Facades\Schema::hasColumn('report_expenses', 'nominal')) {
                    $totalBiayaExport = (float) ReportExpense::sum('nominal');
                }
            }

            fputcsv($handle, ['Perjalanan Dinas (Pajokka)', class_exists(Report::class) ? Report::count() : 0, 'Total Biaya: Rp ' . number_format($totalBiayaExport, 0, ',', '.')]);

            fputcsv($handle, []);
            fputcsv($handle, ['--- DAFTAR PEGAWAI PER UNIT KERJA ---']);
            fputcsv($handle, ['No', 'Unit Kerja', 'Jumlah Pegawai']);
            
            $units = UnitKerja::withCount('pegawai')->get();
            foreach ($units as $idx => $unit) {
                fputcsv($handle, [$idx + 1, $unit->nama, $unit->pegawai_count]);
            }

            fclose($handle);
        }, 200, $headers);
    }
}
