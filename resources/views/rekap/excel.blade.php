<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap & Statistik Gabungan - {{ $tahun }}</title>
</head>
<body>
    <table border="1" cellspacing="0" cellpadding="6">
        <thead>
            <tr>
                <th colspan="4" style="background-color:#0a1931;color:#ffffff;font-weight:bold;text-align:left;">
                    REKAPITULASI &amp; STATISTIK GABUNGAN KINPRO - TAHUN ANGGARAN {{ $tahun }}
                </th>
            </tr>
            <tr style="background-color:#e2e8f0;font-weight:bold;">
                <th>No</th>
                <th>Kategori / Modul</th>
                <th>Total Data</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td>Pegawai Terdaftar</td>
                <td>{{ $totalPegawai }}</td>
                <td>Aktif di Balai Wil. VIII</td>
            </tr>
            <tr>
                <td>2</td>
                <td>Penilaian Kinerja (SKP)</td>
                <td>{{ $totalPenilaian }}</td>
                <td>{{ $totalPenilaian > 0 ? 'Rata-rata: ' . $avgPenilaian : 'Belum ada data penilaian' }}</td>
            </tr>
            <tr>
                <td>3</td>
                <td>Pengajuan Izin / Cuti</td>
                <td>{{ $totalIzin }}</td>
                <td>{{ $izinPending }} pending, {{ $izinApproved }} disetujui</td>
            </tr>
            <tr>
                <td>4</td>
                <td>Pengajuan Lupa Absen</td>
                <td>{{ $totalAbsen }}</td>
                <td>{{ $absenPending }} menunggu verifikasi, {{ max(0, $totalAbsen - $absenPending) }} selesai</td>
            </tr>
            <tr>
                <td>5</td>
                <td>Pengaduan Masyarakat / Internal</td>
                <td>{{ $totalPengaduan }}</td>
                <td>{{ $pengaduanPending }} perlu ditangani, {{ max(0, $totalPengaduan - $pengaduanPending) }} arsip</td>
            </tr>
            <tr>
                <td>6</td>
                <td>Perjalanan Dinas (Pajokka)</td>
                <td>{{ $totalReports }}</td>
                <td>{{ $reportsApproved }} disetujui, Total Biaya: Rp {{ number_format($totalBiaya, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <br>

    <table border="1" cellspacing="0" cellpadding="6">
        <thead>
            <tr>
                <th colspan="4" style="background-color:#0a1931;color:#ffffff;font-weight:bold;text-align:left;">
                    DISTRIBUSI PEGAWAI PER UNIT KERJA
                </th>
            </tr>
            <tr style="background-color:#e2e8f0;font-weight:bold;">
                <th>No</th>
                <th>Unit Kerja</th>
                <th>Jumlah Pegawai</th>
                <th>Persentase</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pegawaiPerUnit as $idx => $unit)
                @php
                    $pct = $totalPegawai > 0 ? round(($unit->pegawai_count / $totalPegawai) * 100, 1) : 0;
                @endphp
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td>{{ $unit->nama }}</td>
                    <td>{{ $unit->pegawai_count }}</td>
                    <td>{{ $pct }}%</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Belum ada data unit kerja.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
