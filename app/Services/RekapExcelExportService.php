<?php

namespace App\Services;

use RuntimeException;
use ZipArchive;

class RekapExcelExportService
{
    /**
     * Build a valid Office Open XML (.xlsx) spreadsheet binary for the rekap export.
     */
    public function generate(array $data): string
    {
        if (! class_exists(ZipArchive::class)) {
            throw new RuntimeException('ZipArchive extension is required to export XLSX files.');
        }

        $tmpFile = tempnam(sys_get_temp_dir(), 'kinpro_rekap_');
        if ($tmpFile === false) {
            throw new RuntimeException('Unable to create temporary file for XLSX export.');
        }

        $zip = new ZipArchive();
        if ($zip->open($tmpFile, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            @unlink($tmpFile);
            throw new RuntimeException('Unable to open temporary XLSX archive.');
        }

        $zip->addFromString('[Content_Types].xml', $this->contentTypesXml());
        $zip->addFromString('_rels/.rels', $this->rootRelsXml());
        $zip->addFromString('xl/workbook.xml', $this->workbookXml());
        $zip->addFromString('xl/_rels/workbook.xml.rels', $this->workbookRelsXml());
        $zip->addFromString('xl/styles.xml', $this->stylesXml());
        $zip->addFromString('xl/worksheets/sheet1.xml', $this->sheetXml($data));
        $zip->close();

        $content = file_get_contents($tmpFile);
        @unlink($tmpFile);

        if ($content === false) {
            throw new RuntimeException('Failed to read generated XLSX archive.');
        }

        return $content;
    }

    private function contentTypesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . '</Types>';
    }

    private function rootRelsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>';
    }

    private function workbookXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets>'
            . '<sheet name="Rekap KinPro" sheetId="1" r:id="rId1"/>'
            . '</sheets>'
            . '</workbook>';
    }

    private function workbookRelsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '</Relationships>';
    }

    private function stylesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<fonts count="3">'
            . '<font><sz val="11"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="11"/><color rgb="FF0F172A"/><name val="Calibri"/></font>'
            . '</fonts>'
            . '<fills count="4">'
            . '<fill><patternFill patternType="none"/></fill>'
            . '<fill><patternFill patternType="gray125"/></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FF0A1931"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFE2E8F0"/></patternFill></fill>'
            . '</fills>'
            . '<borders count="2">'
            . '<border><left/><right/><top/><bottom/><diagonal/></border>'
            . '<border>'
            . '<left style="thin"><color rgb="FFCBD5E1"/></left>'
            . '<right style="thin"><color rgb="FFCBD5E1"/></right>'
            . '<top style="thin"><color rgb="FFCBD5E1"/></top>'
            . '<bottom style="thin"><color rgb="FFCBD5E1"/></bottom>'
            . '<diagonal/>'
            . '</border>'
            . '</borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="5">'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            . '<xf numFmtId="0" fontId="1" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="2" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1" applyAlignment="1"><alignment vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '</cellXfs>'
            . '<cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles>'
            . '</styleSheet>';
    }

    private function sheetXml(array $data): string
    {
        $tahun = (string) ($data['tahun'] ?? date('Y'));
        $totalPegawai = (int) ($data['totalPegawai'] ?? 0);
        $totalPenilaian = (int) ($data['totalPenilaian'] ?? 0);
        $avgPenilaian = $data['avgPenilaian'] ?? 0;
        $totalIzin = (int) ($data['totalIzin'] ?? 0);
        $izinPending = (int) ($data['izinPending'] ?? 0);
        $izinApproved = (int) ($data['izinApproved'] ?? 0);
        $totalAbsen = (int) ($data['totalAbsen'] ?? 0);
        $absenPending = (int) ($data['absenPending'] ?? 0);
        $totalPengaduan = (int) ($data['totalPengaduan'] ?? 0);
        $pengaduanPending = (int) ($data['pengaduanPending'] ?? 0);
        $totalReports = (int) ($data['totalReports'] ?? 0);
        $reportsApproved = (int) ($data['reportsApproved'] ?? 0);
        $totalBiaya = (float) ($data['totalBiaya'] ?? 0);
        $pegawaiPerUnit = $data['pegawaiPerUnit'] ?? [];

        $rows = [];
        $merges = [];

        $rows[] = $this->makeRow(1, [
            ['v' => "REKAPITULASI & STATISTIK GABUNGAN KINPRO - TAHUN ANGGARAN {$tahun}", 's' => 1],
            ['v' => '', 's' => 1],
            ['v' => '', 's' => 1],
            ['v' => '', 's' => 1],
        ]);
        $merges[] = 'A1:D1';

        $rows[] = $this->makeRow(2, [
            ['v' => 'No', 's' => 2],
            ['v' => 'Kategori / Modul', 's' => 2],
            ['v' => 'Total Data', 's' => 2],
            ['v' => 'Keterangan', 's' => 2],
        ]);

        $summaryRows = [
            [1, 'Pegawai Terdaftar', $totalPegawai, 'Aktif di Balai Wil. VIII'],
            [2, 'Penilaian Kinerja (SKP)', $totalPenilaian, $totalPenilaian > 0 ? 'Rata-rata: ' . $avgPenilaian : 'Belum ada data penilaian'],
            [3, 'Pengajuan Izin / Cuti', $totalIzin, "{$izinPending} pending, {$izinApproved} disetujui"],
            [4, 'Pengajuan Lupa Absen', $totalAbsen, "{$absenPending} menunggu verifikasi, " . max(0, $totalAbsen - $absenPending) . ' selesai'],
            [5, 'Pengaduan Masyarakat / Internal', $totalPengaduan, "{$pengaduanPending} perlu ditangani, " . max(0, $totalPengaduan - $pengaduanPending) . ' arsip'],
            [6, 'Perjalanan Dinas (Pajokka)', $totalReports, "{$reportsApproved} disetujui, Total Biaya: Rp " . number_format($totalBiaya, 0, ',', '.')],
        ];

        $rowNum = 3;
        foreach ($summaryRows as $item) {
            $rows[] = $this->makeRow($rowNum, [
                ['v' => $item[0], 's' => 4, 't' => 'n'],
                ['v' => $item[1], 's' => 3],
                ['v' => $item[2], 's' => 4, 't' => 'n'],
                ['v' => $item[3], 's' => 3],
            ]);
            $rowNum++;
        }

        $rowNum++; // blank spacer row

        $rows[] = $this->makeRow($rowNum, [
            ['v' => 'DISTRIBUSI PEGAWAI PER UNIT KERJA', 's' => 1],
            ['v' => '', 's' => 1],
            ['v' => '', 's' => 1],
            ['v' => '', 's' => 1],
        ]);
        $merges[] = "A{$rowNum}:D{$rowNum}";
        $rowNum++;

        $rows[] = $this->makeRow($rowNum, [
            ['v' => 'No', 's' => 2],
            ['v' => 'Unit Kerja', 's' => 2],
            ['v' => 'Jumlah Pegawai', 's' => 2],
            ['v' => 'Persentase', 's' => 2],
        ]);
        $rowNum++;

        $unitIndex = 1;
        $hasUnits = false;
        foreach ($pegawaiPerUnit as $unit) {
            $hasUnits = true;
            $count = (int) ($unit->pegawai_count ?? 0);
            $pct = $totalPegawai > 0 ? round(($count / $totalPegawai) * 100, 1) : 0;
            $rows[] = $this->makeRow($rowNum, [
                ['v' => $unitIndex++, 's' => 4, 't' => 'n'],
                ['v' => (string) ($unit->nama ?? '-'), 's' => 3],
                ['v' => $count, 's' => 4, 't' => 'n'],
                ['v' => "{$pct}%", 's' => 4],
            ]);
            $rowNum++;
        }

        if (! $hasUnits) {
            $rows[] = $this->makeRow($rowNum, [
                ['v' => 'Belum ada data unit kerja.', 's' => 3],
                ['v' => '', 's' => 3],
                ['v' => '', 's' => 3],
                ['v' => '', 's' => 3],
            ]);
            $merges[] = "A{$rowNum}:D{$rowNum}";
        }

        $mergeXml = '';
        if (! empty($merges)) {
            $mergeXml = '<mergeCells count="' . count($merges) . '">';
            foreach ($merges as $ref) {
                $mergeXml .= '<mergeCell ref="' . $ref . '"/>';
            }
            $mergeXml .= '</mergeCells>';
        }

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<cols>'
            . '<col min="1" max="1" width="8" customWidth="1"/>'
            . '<col min="2" max="2" width="38" customWidth="1"/>'
            . '<col min="3" max="3" width="18" customWidth="1"/>'
            . '<col min="4" max="4" width="46" customWidth="1"/>'
            . '</cols>'
            . '<sheetData>' . implode('', $rows) . '</sheetData>'
            . $mergeXml
            . '</worksheet>';
    }

    private function makeRow(int $rowNum, array $cells): string
    {
        $cols = ['A', 'B', 'C', 'D'];
        $xml = '<row r="' . $rowNum . '">';
        foreach ($cells as $idx => $cell) {
            $ref = $cols[$idx] . $rowNum;
            $style = (int) ($cell['s'] ?? 0);
            $type = $cell['t'] ?? 'inlineStr';
            if ($type === 'n') {
                $val = is_numeric($cell['v']) ? $cell['v'] : 0;
                $xml .= '<c r="' . $ref . '" s="' . $style . '" t="n"><v>' . $val . '</v></c>';
            } else {
                $text = htmlspecialchars((string) $cell['v'], ENT_XML1 | ENT_COMPAT, 'UTF-8');
                $xml .= '<c r="' . $ref . '" s="' . $style . '" t="inlineStr"><is><t>' . $text . '</t></is></c>';
            }
        }
        $xml .= '</row>';

        return $xml;
    }
}
