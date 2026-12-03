<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap & Statistik Gabungan - {{ $tahun }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 1.8cm 1.8cm 1.8cm 1.8cm;
        }
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 10pt;
            line-height: 1.4;
            color: #0f172a;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }
        .header-table td {
            vertical-align: middle;
        }
        .instansi-logo-cell {
            width: 68pt;
            text-align: left;
            padding-right: 8pt;
            padding-bottom: 4pt;
        }
        .instansi-title {
            text-align: center;
            border-bottom: 2.5px solid #000;
            padding-bottom: 5pt;
        }
        .instansi-kementerian {
            font-size: 15pt;
            font-weight: bold;
            text-transform: uppercase;
            line-height: 1.1;
        }
        .instansi-badan {
            font-size: 11pt;
            font-weight: bold;
            text-transform: uppercase;
            line-height: 1.15;
            margin-top: 2px;
        }
        .instansi-unit {
            font-size: 9.5pt;
            font-weight: bold;
            text-transform: uppercase;
            line-height: 1.15;
            margin-top: 2px;
            margin-bottom: 3px;
        }
        .instansi-address {
            font-size: 7.5pt;
            line-height: 1.2;
        }
        .doc-title {
            text-align: center;
            font-size: 12pt;
            font-weight: bold;
            text-transform: uppercase;
            margin-top: 8px;
            margin-bottom: 2px;
        }
        .doc-subtitle {
            text-align: center;
            font-size: 9pt;
            color: #475569;
            margin-bottom: 14px;
        }
        .section-title {
            font-size: 10pt;
            font-weight: bold;
            text-transform: uppercase;
            color: #0a1931;
            border-left: 3px solid #1769aa;
            padding-left: 7px;
            margin-top: 14px;
            margin-bottom: 6px;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        table.data-table th,
        table.data-table td {
            border: 1px solid #cbd5e1;
            padding: 6px 8px;
            font-size: 9pt;
        }
        table.data-table th {
            background-color: #f1f5f9;
            color: #0f172a;
            font-weight: bold;
            text-align: left;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .font-bold {
            font-weight: bold;
        }
        .footer-note {
            margin-top: 16px;
            padding-top: 8px;
            border-top: 1px solid #cbd5e1;
            font-size: 8pt;
            color: #64748b;
            text-align: right;
        }
    </style>
</head>
<body>
    @php
        $puLogoPath = public_path('images/logo-pu.png');
        $puLogoSrc = file_exists($puLogoPath)
            ? 'data:image/png;base64,' . base64_encode(file_get_contents($puLogoPath))
            : null;
        $kopData = \App\Models\KopSurat::displayData($kop ?? null);
    @endphp

    <table class="header-table">
        <tr>
            @if ($puLogoSrc)
                <td class="instansi-logo-cell">
                    <img src="{{ $puLogoSrc }}" style="width: 56pt; height: 56pt;">
                </td>
            @endif
            <td class="instansi-title">
                <div class="instansi-kementerian">{{ $kopData['kementerian'] }}</div>
                <div class="instansi-badan">{{ $kopData['badan'] }}</div>
                <div class="instansi-unit">{{ $kopData['unit_kerja'] }}</div>
                <div class="instansi-address">{{ $kopData['address_line'] }}</div>
            </td>
        </tr>
    </table>

    <div class="doc-title">REKAPITULASI &amp; STATISTIK GABUNGAN</div>
    <div class="doc-subtitle">Tahun Anggaran {{ $tahun }} &bull; Tanggal Cetak: {{ date('d/m/Y H:i') }}</div>

    <div class="section-title">1. Ringkasan Eksekutif Modul</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 32px;" class="text-center">No</th>
                <th>Kategori / Modul</th>
                <th style="width: 110px;" class="text-right">Total Data</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="text-center">1</td>
                <td class="font-bold">Pegawai Terdaftar</td>
                <td class="text-right font-bold">{{ $totalPegawai }}</td>
                <td>Terdaftar aktif di Balai Wil. VIII</td>
            </tr>
            <tr>
                <td class="text-center">2</td>
                <td class="font-bold">Penilaian Kinerja (SKP)</td>
                <td class="text-right font-bold">{{ $totalPenilaian }}</td>
                <td>{{ $totalPenilaian > 0 ? 'Rata-rata nilai: ' . $avgPenilaian : 'Belum ada data penilaian' }}</td>
            </tr>
            <tr>
                <td class="text-center">3</td>
                <td class="font-bold">Perjalanan Dinas (Pajokka)</td>
                <td class="text-right font-bold">{{ $totalReports }}</td>
                <td>{{ $reportsApproved }} disetujui &bull; Total biaya: Rp {{ number_format($totalBiaya, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="text-center">4</td>
                <td class="font-bold">Pengajuan Izin / Cuti</td>
                <td class="text-right font-bold">{{ $totalIzin }}</td>
                <td>{{ $izinPending }} pending &bull; {{ $izinApproved }} disetujui</td>
            </tr>
            <tr>
                <td class="text-center">5</td>
                <td class="font-bold">Pengajuan Lupa Absen</td>
                <td class="text-right font-bold">{{ $totalAbsen }}</td>
                <td>{{ $absenPending }} menunggu verifikasi &bull; {{ max(0, $totalAbsen - $absenPending) }} selesai</td>
            </tr>
            <tr>
                <td class="text-center">6</td>
                <td class="font-bold">Pengaduan Masyarakat / WBS</td>
                <td class="text-right font-bold">{{ $totalPengaduan }}</td>
                <td>{{ $pengaduanPending }} perlu ditangani &bull; {{ max(0, $totalPengaduan - $pengaduanPending) }} arsip</td>
            </tr>
        </tbody>
    </table>

    <div class="section-title">2. Distribusi Pegawai per Unit Kerja</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 32px;" class="text-center">No</th>
                <th>Unit Kerja</th>
                <th style="width: 110px;" class="text-right">Jumlah Pegawai</th>
                <th style="width: 90px;" class="text-right">Persentase</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pegawaiPerUnit as $idx => $unit)
                @php
                    $pct = $totalPegawai > 0 ? round(($unit->pegawai_count / $totalPegawai) * 100, 1) : 0;
                @endphp
                <tr>
                    <td class="text-center">{{ $idx + 1 }}</td>
                    <td>{{ $unit->nama }}</td>
                    <td class="text-right font-bold">{{ $unit->pegawai_count }}</td>
                    <td class="text-right">{{ $pct }}%</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">Belum ada data distribusi unit kerja.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer-note">
        Dokumen dihasilkan otomatis oleh Sistem KinPro &bull; {{ $kopData['unit_kerja'] }}
    </div>
</body>
</html>
