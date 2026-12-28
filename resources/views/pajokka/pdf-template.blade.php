<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Perjalanan Dinas - {{ $report->nomor_surat_tugas }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 2cm 2cm 2cm 2cm;
        }
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 10.5pt;
            line-height: 1.4;
            color: #000;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }
        .header-table td {
            vertical-align: middle;
        }
        .instansi-logo-cell {
            width: 72pt;
            text-align: left;
            vertical-align: middle;
            padding-right: 8pt;
            padding-bottom: 3pt;
        }
        .instansi-title {
            text-align: center;
            border-bottom: 2.5px solid #000;
            padding-bottom: 4pt;
        }
        .instansi-kementerian {
            font-size: 19.5pt;
            font-weight: bold;
            text-transform: uppercase;
            line-height: 1.05;
            letter-spacing: 0.2px;
        }
        .instansi-badan {
            font-size: 12.8pt;
            font-weight: bold;
            text-transform: uppercase;
            line-height: 1.15;
            margin-top: 2px;
            letter-spacing: 0.1px;
        }
        .instansi-unit {
            font-size: 10.2pt;
            font-weight: bold;
            text-transform: uppercase;
            line-height: 1.15;
            margin-top: 2px;
            margin-bottom: 3px;
        }
        .instansi-address {
            font-size: 8pt;
            font-weight: normal;
            line-height: 1.2;
        }
        .title-doc {
            text-align: center;
            font-size: 12pt;
            font-weight: bold;
            text-transform: uppercase;
            margin-top: 10px;
            margin-bottom: 15px;
            text-decoration: underline;
        }
        .meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        .meta-table td {
            padding: 3px 0;
            vertical-align: top;
            font-size: 11pt;
        }
        .meta-label {
            width: 250px;
        }
        .meta-sep {
            width: 10px;
        }
        .paragraph {
            text-align: justify;
            margin-bottom: 10px;
            text-indent: 40px;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
            margin-bottom: 15px;
        }
        .data-table th, .data-table td {
            border: 1px solid #000;
            padding: 5px 7px;
            font-size: 10pt;
            vertical-align: top;
        }
        .data-table th {
            background-color: #f2f2f2;
            text-align: center;
            font-weight: bold;
        }
        .day-header {
            font-weight: bold;
            margin-bottom: 3px;
        }
        .schedule-line {
            margin-bottom: 2px;
        }
        .ttd-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
            page-break-inside: avoid;
        }
        .ttd-table td {
            vertical-align: top;
            width: 50%;
        }
        .page-break {
            page-break-before: always;
        }
        .img-item {
            margin-top: 12px;
            margin-bottom: 18px;
            text-align: center;
            page-break-inside: avoid;
        }
        .img-box {
            border: 1px solid #d1d5db;
            padding: 8px;
            background-color: #f9fafb;
            text-align: center;
        }
        .img-box img {
            max-width: 100%;
            max-height: 540px;
            width: auto;
            height: auto;
            display: block;
            margin: 0 auto;
        }
        .img-caption {
            font-size: 10pt;
            font-weight: bold;
            margin-top: 8px;
            color: #111827;
        }
    </style>
</head>
<body>

    <!-- Header / Kop Surat -->
    @php
        $puLogoPath = public_path('images/logo-pu.png');
        $puLogoSrc = file_exists($puLogoPath)
            ? 'data:image/png;base64,' . base64_encode(file_get_contents($puLogoPath))
            : null;
    @endphp
    @if ($kop && $kop->logo_path && file_exists(storage_path('app/public/' . $kop->logo_path)))
        <div style="width: 100%; text-align: center; margin-bottom: 15px;">
            <img src="{{ storage_path('app/public/' . $kop->logo_path) }}" style="width: 100%; max-height: 120px; object-fit: contain;">
        </div>
    @else
        <table class="header-table">
            <tr>
                @if ($puLogoSrc)
                    <td class="instansi-logo-cell">
                        <img src="{{ $puLogoSrc }}" style="width: 64pt; height: 64pt;">
                    </td>
                @endif
                <td class="instansi-title">
                    @php $kopData = \App\Models\KopSurat::displayData($kop); @endphp
                    <div class="instansi-kementerian">{{ $kopData['kementerian'] }}</div>
                    <div class="instansi-badan">{{ $kopData['badan'] }}</div>
                    <div class="instansi-unit">{{ $kopData['unit_kerja'] }}</div>
                    <div class="instansi-address">{{ $kopData['address_line'] }}</div>
                </td>
            </tr>
        </table>
    @endif

    <!-- Judul Dokumen -->
    <div class="title-doc">
        LAPORAN PELAKSANAAN PERJALANAN DINAS
    </div>

    <!-- Metadata Surat -->
    @php
        $pelaksanaList = $report->resolvedPelaksanaList();
        $tanggalSuratStr = $report->tanggal_surat_tugas ? $report->tanggal_surat_tugas->translatedFormat('d F Y') : '-';
        if ($report->tgl_mulai_dinas && $report->tgl_selesai_dinas) {
            if ($report->tgl_mulai_dinas->isSameDay($report->tgl_selesai_dinas)) {
                $periodeStr = $report->tgl_mulai_dinas->translatedFormat('d F Y');
            } elseif ($report->tgl_mulai_dinas->format('Y-m') === $report->tgl_selesai_dinas->format('Y-m')) {
                $periodeStr = $report->tgl_mulai_dinas->translatedFormat('d') . ' s.d ' . $report->tgl_selesai_dinas->translatedFormat('d F Y');
            } elseif ($report->tgl_mulai_dinas->year === $report->tgl_selesai_dinas->year) {
                $periodeStr = $report->tgl_mulai_dinas->translatedFormat('d F') . ' s.d ' . $report->tgl_selesai_dinas->translatedFormat('d F Y');
            } else {
                $periodeStr = $report->tgl_mulai_dinas->translatedFormat('d F Y') . ' s.d ' . $report->tgl_selesai_dinas->translatedFormat('d F Y');
            }
        } else {
            $periodeStr = '-';
        }
    @endphp

    <table class="meta-table">
        <tr>
            <td class="meta-label">Nomor Surat Tugas</td>
            <td class="meta-sep">:</td>
            <td>{{ $report->nomor_surat_tugas }}, tanggal {{ $tanggalSuratStr }}</td>
        </tr>
        <tr>
            <td class="meta-label">Periode Perjalanan Dinas</td>
            <td class="meta-sep">:</td>
            <td>{{ $periodeStr }}</td>
        </tr>
        <tr>
            <td class="meta-label">Kota Tujuan Perjalanan Dinas</td>
            <td class="meta-sep">:</td>
            <td>{{ $report->kota_tujuan }}</td>
        </tr>
        <tr>
            <td class="meta-label">Hal / Perihal Perjalanan Dinas</td>
            <td class="meta-sep">:</td>
            <td>{{ $report->isi_pointer ?? '-' }}</td>
        </tr>
        <tr>
            <td class="meta-label">Nama Pelaksana Perjalanan Dinas</td>
            <td class="meta-sep">:</td>
            <td>
                @if (count($pelaksanaList) === 1)
                    {{ $pelaksanaList[0]['name'] }}
                @else
                    @foreach ($pelaksanaList as $idx => $p)
                        {{ $idx + 1 }}. {{ $p['name'] }}@if (!$loop->last)<br>@endif
                    @endforeach
                @endif
            </td>
        </tr>
    </table>

    <!-- Paragraf Pembuka -->
    <p class="paragraph">
        Berdasarkan Surat Tugas Nomor {{ $report->nomor_surat_tugas }} bersama ini kami sampaikan laporan pelaksanaan perjalanan dinas sebagai berikut:
    </p>

    <!-- Tabel Jadwal Kegiatan -->
    @php
        // Group schedules by tanggal
        $groupedSchedules = $report->schedules->groupBy(function($s) {
            return $s->tanggal ? $s->tanggal->format('Y-m-d') : 'unknown';
        });
        $dayNumber = 0;
    @endphp

    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 35px;">No</th>
                <th>Uraian Kegiatan</th>
                <th style="width: 180px;">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($groupedSchedules as $date => $schedules)
                @php
                    $dayNumber++;
                    $firstSchedule = $schedules->first();
                    $dateObj = $firstSchedule->tanggal;
                    $dayNames = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
                    $dayName = $dateObj ? $dayNames[$dateObj->dayOfWeek] : '-';
                    $dateFormatted = $dateObj ? $dateObj->translatedFormat('j F Y') : '-';
                @endphp
                <tr>
                    <td style="text-align: center;">{{ $dayNumber }}</td>
                    <td>
                        <div class="day-header">{{ $dayName }}, {{ $dateFormatted }}</div>
                        {!! nl2br(e(str_replace('➢', '-', $firstSchedule->uraian_kegiatan))) !!}
                        @foreach ($schedules->slice(1) as $extra)
                            <br>{!! nl2br(e(str_replace('➢', '-', $extra->uraian_kegiatan))) !!}
                        @endforeach
                    </td>
                    <td>
                        {{ $firstSchedule->lokasi_keterangan ?? '-' }}
                        @foreach ($schedules->slice(1) as $extra)
                            @if ($extra->lokasi_keterangan)
                                <br>{{ $extra->lokasi_keterangan }}
                            @endif
                        @endforeach
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Pointer Narasi Substansi (jika ada, sebagai paragraf lanjutan) -->
    @if ($report->pointer_substansi)
        <p class="paragraph">
            {!! nl2br(e($report->pointer_substansi)) !!}
        </p>
    @endif

    <!-- Tabel Rincian Biaya & Metode Pembayaran (Per-Item KKP & Cash) -->
    @if ($report->expenses->count() > 0)
        <div style="font-weight: bold; margin-top: 10px; margin-bottom: 5px; font-size: 10pt;">
            RINCIAN PENGELUARAN & METODE PEMBAYARAN:
        </div>
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 30px;">No</th>
                    <th>Komponen Biaya</th>
                    <th style="width: 90px;">Metode Bayar</th>
                    <th style="width: 110px;">Nominal (Rp)</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($report->expenses as $idx => $exp)
                    <tr>
                        <td style="text-align: center;">{{ $idx + 1 }}</td>
                        <td>{{ $exp->expense_type }} @if($exp->description)<br><i style="font-size: 9pt; color: #555;">({{ $exp->description }})</i>@endif</td>
                        <td style="text-align: center; font-weight: bold;">{{ strtoupper($exp->payment_method) }}</td>
                        <td style="text-align: right; font-family: monospace;">{{ number_format($exp->amount, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr style="background-color: #f9f9f9; font-weight: bold;">
                    <td colspan="3" style="text-align: right;">Subtotal KKP:</td>
                    <td style="text-align: right; font-family: monospace;">Rp {{ number_format($report->total_kkp, 0, ',', '.') }}</td>
                </tr>
                <tr style="background-color: #f9f9f9; font-weight: bold;">
                    <td colspan="3" style="text-align: right;">Subtotal Cash:</td>
                    <td style="text-align: right; font-family: monospace;">Rp {{ number_format($report->total_cash, 0, ',', '.') }}</td>
                </tr>
                <tr style="background-color: #e6f0fa; font-weight: bold;">
                    <td colspan="3" style="text-align: right;">TOTAL BIAYA DINAS:</td>
                    <td style="text-align: right; font-family: monospace;">Rp {{ number_format($report->total_cost, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>
    @endif

    <!-- Pengesahan / TTD -->
    <table class="ttd-table">
        <tr>
            <td style="text-align: center;">
                <br>
                Pejabat Pembuat Komitmen,
                <br><br><br><br>
                <strong><u>{{ $report->ppk->nama ?? '-' }}</u></strong><br>
                NIP. {{ $report->ppk->nip ?? '-' }}
            </td>
            <td style="text-align: center;">
                Makassar, {{ $report->tanggal_sppd ? $report->tanggal_sppd->translatedFormat('d F Y') : $report->tgl_selesai_dinas->translatedFormat('d F Y') }}<br>
                Pelaksana Dinas,
                <br><br><br><br>
                <strong><u>{{ $pelaksanaList[0]['name'] ?? $report->user->name }}</u></strong><br>
                NIP. {{ $pelaksanaList[0]['nip'] ?? ($report->user->nip ?? '-') }}
            </td>
        </tr>
    </table>

    <!-- Lampiran Berkas & Dokumentasi Gambar (Halaman Baru) -->
    @php
        $attachments = $report->attachments;
        $renderer = app(\App\Services\PdfAttachmentRenderer::class);
        $validDocs = $dokumentasiFiles ?? $renderer->collectDokumentasiImagesForPdf($attachments);
        $validFiles = $renderedOtherFiles ?? $renderer->collectOtherAttachmentImagesForPdf($attachments);
    @endphp

    @if ($validFiles->count() > 0 || $validDocs->count() > 0)
        <div class="page-break"></div>

        @if ($validFiles->count() > 0)
            <div class="title-doc">
                LAMPIRAN BUKTI FISIK & STRUK PENGELUARAN
            </div>
            @foreach ($validFiles as $item)
                <div class="img-item">
                    <div class="img-box">
                        <img src="{{ $item['path'] }}">
                        <div class="img-caption">{{ $item['label'] }}</div>
                    </div>
                </div>
            @endforeach
        @endif

        @if ($validDocs->count() > 0)
            @if ($validFiles->count() > 0)
                <div class="page-break"></div>
            @endif
            <div class="title-doc">
                LAMPIRAN DOKUMENTASI KEGIATAN (MAKS 8 FOTO)
            </div>
            @foreach ($validDocs as $item)
                <div class="img-item">
                    <div class="img-box">
                        <img src="{{ $item['path'] }}">
                        <div class="img-caption">{{ $item['label'] }}</div>
                    </div>
                </div>
            @endforeach
        @endif
    @endif

</body>
</html>
