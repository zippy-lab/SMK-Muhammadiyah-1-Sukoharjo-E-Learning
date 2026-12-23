<?php

namespace App\Services;

use ZipArchive;

/**
 * Zero-dependency OpenXML (.xlsx) generator for styled Timetable Matrix workbooks.
 * Produces 2 sheets: "Jadwal Kelas" (matrix) and "Panduan Pengisian" (instructions).
 */
class TimetableXlsxBuilder
{
    private function esc(string $text): string
    {
        return htmlspecialchars($text, ENT_XML1 | ENT_COMPAT, 'UTF-8');
    }

    private function colLetter(int $index): string
    {
        $letter = '';
        $n = $index;
        while ($n >= 0) {
            $letter = chr(($n % 26) + 65) . $letter;
            $n = intdiv($n, 26) - 1;
        }
        return $letter;
    }

    /**
     * Build a real .xlsx binary string for a flat 5-column tabular timetable workbook
     * (Sheet 1: "Jadwal Kelas" with columns hari, jam_pelajaran, waktu, mata_pelajaran, kode_guru;
     *  Sheet 2: "Panduan Pengisian" with instructions, teacher code directory, and subject list).
     *
     * @param array<int, array{hari:string, jam_pelajaran:string|int, waktu:string, mata_pelajaran:string, kode_guru:string}> $rows
     * @param string $sheetTitle
     * @param array<int, array{code:string, name:string}> $teacherDirectory
     * @param array<int, array{code:string, name:string}> $subjectDirectory
     * @return string Binary .xlsx contents
     */
    public function buildTabular(
        array $rows,
        string $sheetTitle = 'Jadwal Kelas',
        array $teacherDirectory = [],
        array $subjectDirectory = []
    ): string {
        $headers = ['hari', 'jam_pelajaran', 'waktu', 'mata_pelajaran', 'kode_guru'];
        $colWidths = [14, 16, 20, 34, 18];

        // Sheet 1: "Jadwal Kelas"
        $s1Rows = [];
        $hCells = [];
        foreach ($headers as $cIdx => $text) {
            $ref = $this->colLetter($cIdx) . '1';
            $hCells[] = '<c r="' . $ref . '" t="inlineStr" s="1"><is><t>' . $this->esc($text) . '</t></is></c>';
        }
        $s1Rows[] = '<row r="1" ht="30" customHeight="1">' . implode('', $hCells) . '</row>';

        foreach ($rows as $idx => $r) {
            $rNum = $idx + 2;
            $vals = [
                (string) ($r['hari'] ?? ''),
                (string) ($r['jam_pelajaran'] ?? ''),
                (string) ($r['waktu'] ?? ''),
                (string) ($r['mata_pelajaran'] ?? ''),
                (string) ($r['kode_guru'] ?? ''),
            ];
            $cells = [];
            foreach ($vals as $cIdx => $val) {
                $ref = $this->colLetter($cIdx) . $rNum;
                $cells[] = '<c r="' . $ref . '" t="inlineStr" s="5"><is><t>' . $this->esc($val) . '</t></is></c>';
            }
            $s1Rows[] = '<row r="' . $rNum . '" ht="24" customHeight="1">' . implode('', $cells) . '</row>';
        }

        $colsXml = '<cols>';
        foreach ($colWidths as $i => $w) {
            $n = $i + 1;
            $colsXml .= '<col min="' . $n . '" max="' . $n . '" width="' . $w . '" customWidth="1"/>';
        }
        $colsXml .= '</cols>';

        $sheet1Xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . $colsXml
            . '<sheetData>' . implode('', $s1Rows) . '</sheetData>'
            . '</worksheet>';

        // Sheet 2: "Panduan Pengisian"
        $guideLines = [
            ['Panduan Pengisian Template Jadwal Pelajaran — SMK Mutuharjo E-Learning', 1],
            ['1. Gunakan sheet "Jadwal Kelas" dengan struktur 5 kolom wajib di Baris 1: hari | jam_pelajaran | waktu | mata_pelajaran | kode_guru.', 5],
            ['2. Kolom hari: isi dengan Senin, Selasa, Rabu, Kamis, Jumat, atau Sabtu.', 5],
            ['3. Kolom jam_pelajaran: isi dengan angka urutan jam pelajaran (contoh: 1, 2, 3, dst.).', 5],
            ['4. Kolom waktu: wajib menggunakan format rentang HH:mm - HH:mm (contoh: 07:00 - 07:40 atau 07:00-07:40) dengan jam mulai < jam selesai.', 5],
            ['5. Kolom mata_pelajaran: isi sesuai nama resmi mata pelajaran yang terdaftar di sistem (lihat daftar referensi di bawah).', 5],
            ['6. Kolom kode_guru: isi sesuai Kode Guru (internal_code / username) yang terdaftar di sistem (lihat daftar referensi di bawah).', 5],
            ['7. Sistem menerapkan validasi ketat All-or-Nothing: jika ada 1 baris tidak valid, seluruh impor dibatalkan.', 5],
        ];

        $s2Rows = [];
        $rNum = 1;
        foreach ($guideLines as $idx => [$text, $style]) {
            $ht = $idx === 0 ? 30 : 24;
            $s2Rows[] = '<row r="' . $rNum . '" ht="' . $ht . '" customHeight="1">'
                . '<c r="A' . $rNum . '" t="inlineStr" s="' . $style . '"><is><t>' . $this->esc($text) . '</t></is></c>'
                . '</row>';
            $rNum++;
        }

        if (!empty($teacherDirectory)) {
            $rNum++;
            $s2Rows[] = '<row r="' . $rNum . '" ht="26" customHeight="1">'
                . '<c r="A' . $rNum . '" t="inlineStr" s="1"><is><t>kode_guru</t></is></c>'
                . '<c r="B' . $rNum . '" t="inlineStr" s="1"><is><t>Nama Lengkap Guru</t></is></c>'
                . '</row>';
            $rNum++;
            foreach ($teacherDirectory as $tRow) {
                $s2Rows[] = '<row r="' . $rNum . '" ht="22" customHeight="1">'
                    . '<c r="A' . $rNum . '" t="inlineStr" s="3"><is><t>' . $this->esc((string) ($tRow['code'] ?? '')) . '</t></is></c>'
                    . '<c r="B' . $rNum . '" t="inlineStr" s="5"><is><t>' . $this->esc((string) ($tRow['name'] ?? '')) . '</t></is></c>'
                    . '</row>';
                $rNum++;
            }
        }

        if (!empty($subjectDirectory)) {
            $rNum++;
            $s2Rows[] = '<row r="' . $rNum . '" ht="26" customHeight="1">'
                . '<c r="A' . $rNum . '" t="inlineStr" s="1"><is><t>Kode Mapel</t></is></c>'
                . '<c r="B' . $rNum . '" t="inlineStr" s="1"><is><t>mata_pelajaran (Nama Resmi)</t></is></c>'
                . '</row>';
            $rNum++;
            foreach ($subjectDirectory as $sRow) {
                $s2Rows[] = '<row r="' . $rNum . '" ht="22" customHeight="1">'
                    . '<c r="A' . $rNum . '" t="inlineStr" s="3"><is><t>' . $this->esc((string) ($sRow['code'] ?? '')) . '</t></is></c>'
                    . '<c r="B' . $rNum . '" t="inlineStr" s="5"><is><t>' . $this->esc((string) ($sRow['name'] ?? '')) . '</t></is></c>'
                    . '</row>';
                $rNum++;
            }
        }

        $sheet2Xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<cols><col min="1" max="1" width="38" customWidth="1"/><col min="2" max="2" width="72" customWidth="1"/></cols>'
            . '<sheetData>' . implode('', $s2Rows) . '</sheetData>'
            . '</worksheet>';

        return $this->packageWorkbook($sheetTitle, $sheet1Xml, $sheet2Xml);
    }

    /**
     * Build a real .xlsx binary string for a transposed timetable matrix
     * (Row 1: Jam / Waktu + Senin..Jumat; Column A: Jam 1..N & ISTIRAHAT).
     *
     * @param array<int, array{id?:string, type:string, label:string, start:string, end:string}> $columns
     * @param array<string, array<int, string>> $dayCells Map day ('Senin'..'Jumat') => array of cell strings aligned with period rows (0-based)
     * @param string $sheetTitle
     * @param string $placeholder
     * @param array<int, array{code:string, name:string}> $teacherDirectory
     * @return string Binary .xlsx contents
     */
    public function build(
        array $columns,
        array $dayCells,
        string $sheetTitle = 'Jadwal Kelas',
        string $placeholder = '',
        array $teacherDirectory = []
    ): string {
        $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
        $headers = array_merge(['Jam / Waktu'], $days);
        $colWidths = [32, 28, 28, 28, 28, 28];

        // Build Sheet 1 XML ("Jadwal Kelas")
        $s1Rows = [];
        // Row 1: Blue headers (Jam / Waktu, Senin..Jumat)
        $cells = [];
        foreach ($headers as $cIdx => $text) {
            $ref = $this->colLetter($cIdx) . '1';
            $cells[] = '<c r="' . $ref . '" t="inlineStr" s="1"><is><t>' . $this->esc($text) . '</t></is></c>';
        }
        $s1Rows[] = '<row r="1" ht="34" customHeight="1">' . implode('', $cells) . '</row>';

        // Rows 2..N: Periods & Breaks vertically in Column A
        $merges = [];
        $pCounter = 0;
        foreach ($columns as $idx => $col) {
            $rNum = $idx + 2;
            $type = ($col['type'] ?? 'period') === 'break' ? 'break' : 'period';
            $label = trim((string) ($col['label'] ?? ''));
            $start = substr((string) ($col['start'] ?? ''), 0, 5);
            $end = substr((string) ($col['end'] ?? ''), 0, 5);
            $timePart = ($start && $end) ? " ({$start}-{$end})" : '';

            $cells = [];
            if ($type === 'break') {
                $rowTitle = (stripos($label, 'ISTIRAHAT') !== false ? $label : "ISTIRAHAT {$label}") . $timePart;
                $cells[] = '<c r="A' . $rNum . '" t="inlineStr" s="4"><is><t>' . $this->esc($rowTitle) . '</t></is></c>';
                foreach ($days as $dIdx => $_) {
                    $colL = $this->colLetter($dIdx + 1);
                    $txt = $dIdx === 0 ? 'ISTIRAHAT' : '';
                    $cells[] = '<c r="' . $colL . $rNum . '" t="inlineStr" s="4"><is><t>' . $this->esc($txt) . '</t></is></c>';
                }
                $merges[] = '<mergeCell ref="B' . $rNum . ':F' . $rNum . '"/>';
            } else {
                $rowTitle = (stripos($label, 'Jam') === 0 ? $label : "Jam {$label}") . $timePart;
                $cells[] = '<c r="A' . $rNum . '" t="inlineStr" s="3"><is><t>' . $this->esc($rowTitle) . '</t></is></c>';
                foreach ($days as $dIdx => $day) {
                    $colL = $this->colLetter($dIdx + 1);
                    $rawVal = trim((string) ($dayCells[$day][$pCounter] ?? ''));
                    if ($rawVal === '' && $placeholder !== '') {
                        $cells[] = '<c r="' . $colL . $rNum . '" t="inlineStr" s="6"><is><t>' . $this->esc($placeholder) . '</t></is></c>';
                    } else {
                        $cells[] = '<c r="' . $colL . $rNum . '" t="inlineStr" s="5"><is><t>' . $this->esc($rawVal) . '</t></is></c>';
                    }
                }
                $pCounter++;
            }
            $s1Rows[] = '<row r="' . $rNum . '" ht="36" customHeight="1">' . implode('', $cells) . '</row>';
        }

        $colsXml = '<cols>';
        foreach ($colWidths as $i => $w) {
            $n = $i + 1;
            $colsXml .= '<col min="' . $n . '" max="' . $n . '" width="' . $w . '" customWidth="1"/>';
        }
        $colsXml .= '</cols>';

        $mergeXml = !empty($merges) ? '<mergeCells count="' . count($merges) . '">' . implode('', $merges) . '</mergeCells>' : '';
        $sheet1Xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . $colsXml
            . '<sheetData>' . implode('', $s1Rows) . '</sheetData>'
            . $mergeXml
            . '</worksheet>';

        // Build Sheet 2 XML ("Panduan Pengisian")
        $guideRows = [
            ['Panduan Pengisian Template Jadwal Pelajaran — SMK Mutuharjo E-Learning', 1, ''],
            ['1. Gunakan sheet "Jadwal Kelas" sebagai lembar utama yang akan diimpor kembali ke sistem.', 5, ''],
            ['2. Baris 1 (Kolom B–F) adalah header Hari: Senin, Selasa, Rabu, Kamis, dan Jumat.', 5, ''],
            ['3. Kolom A (mulai Baris 2 ke bawah) adalah urutan Jam Pelajaran & Istirahat. Contoh: Jam 1 (07:00-07:40), Jam 2 (07:40-08:20), dst.', 5, ''],
            ['4. Baris istirahat wajib mengandung kata ISTIRAHAT di Kolom A (misal: ISTIRAHAT 1 (09:40-10:00)) dan otomatis dilewati saat impor.', 5, ''],
            ['5. Format isi sel jadwal (Kolom B–F): Nama Mata Pelajaran | Kode Guru (pisahkan dengan tanda garis vertikal |, misal: Matematika | G-RPL-01).', 5, ''],
            ['6. Jika kegiatan tidak memiliki guru (misal: Upacara Bendera / Pembiasaan / Temu Wali), cukup tulis nama kegiatannya saja tanpa tanda |.', 5, ''],
            ['7. Jika Kode Guru tidak ditemukan di database, sistem akan menampilkan peringatan beserta detail Hari, Jam, dan Kode Guru tersebut.', 5, ''],
        ];

        $s2Rows = [];
        $rNum = 1;
        foreach ($guideRows as $idx => [$text, $style, $colB]) {
            $ht = $idx === 0 ? 30 : 24;
            $s2Rows[] = '<row r="' . $rNum . '" ht="' . $ht . '" customHeight="1">'
                . '<c r="A' . $rNum . '" t="inlineStr" s="' . $style . '"><is><t>' . $this->esc($text) . '</t></is></c>'
                . '</row>';
            $rNum++;
        }

        if (!empty($teacherDirectory)) {
            $rNum++; // blank spacer row
            $s2Rows[] = '<row r="' . $rNum . '" ht="26" customHeight="1">'
                . '<c r="A' . $rNum . '" t="inlineStr" s="1"><is><t>Kode Guru</t></is></c>'
                . '<c r="B' . $rNum . '" t="inlineStr" s="1"><is><t>Nama Lengkap Guru</t></is></c>'
                . '</row>';
            $rNum++;
            foreach ($teacherDirectory as $tRow) {
                $s2Rows[] = '<row r="' . $rNum . '" ht="22" customHeight="1">'
                    . '<c r="A' . $rNum . '" t="inlineStr" s="3"><is><t>' . $this->esc((string) ($tRow['code'] ?? '')) . '</t></is></c>'
                    . '<c r="B' . $rNum . '" t="inlineStr" s="5"><is><t>' . $this->esc((string) ($tRow['name'] ?? '')) . '</t></is></c>'
                    . '</row>';
                $rNum++;
            }
        }

        $sheet2Xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<cols><col min="1" max="1" width="42" customWidth="1"/><col min="2" max="2" width="68" customWidth="1"/></cols>'
            . '<sheetData>' . implode('', $s2Rows) . '</sheetData>'
            . '</worksheet>';

        return $this->packageWorkbook($sheetTitle, $sheet1Xml, $sheet2Xml);
    }

    private function packageWorkbook(string $sheetTitle, string $sheet1Xml, string $sheet2Xml): string
    {
        // Styles XML:
        // s=0 default
        // s=1 blue header (white bold text, centered, wrapped, border)
        // s=2 amber break header (white bold text, centered, wrapped, border)
        // s=3 day label (light slate bg, bold dark text, centered, border)
        // s=4 break body (soft yellow bg, bold amber text, centered, border)
        // s=5 regular lesson cell (white bg, dark text, wrapped, left/center, border)
        $stylesXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<fonts count="5">'
            . '<font><sz val="10"/><name val="Calibri"/><color rgb="FF0F172A"/></font>'
            . '<font><b/><sz val="10"/><name val="Calibri"/><color rgb="FFFFFFFF"/></font>'
            . '<font><b/><sz val="10"/><name val="Calibri"/><color rgb="FF0F172A"/></font>'
            . '<font><b/><sz val="10"/><name val="Calibri"/><color rgb="FF92400E"/></font>'
            . '<font><i/><sz val="9"/><name val="Calibri"/><color rgb="FF94A3B8"/></font>'
            . '</fonts>'
            . '<fills count="6">'
            . '<fill><patternFill patternType="none"/></fill>'
            . '<fill><patternFill patternType="gray125"/></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FF2563EB"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFD97706"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFF1F5F9"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFFEF3C7"/></patternFill></fill>'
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
            . '<cellXfs count="7">'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            . '<xf numFmtId="0" fontId="1" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="1" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="2" fillId="4" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="3" fillId="5" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="4" fillId="0" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            . '</cellXfs>'
            . '</styleSheet>';

        $contentTypesXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet2.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . '</Types>';

        $rootRelsXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>';

        $workbookXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets>'
            . '<sheet name="' . $this->esc($sheetTitle) . '" sheetId="1" r:id="rId1"/>'
            . '<sheet name="Panduan Pengisian" sheetId="2" r:id="rId2"/>'
            . '</sheets>'
            . '</workbook>';

        $workbookRelsXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet2.xml"/>'
            . '<Relationship Id="rId3" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '</Relationships>';

        $tmpDir = storage_path('app/private');
        if (!is_dir($tmpDir)) {
            @mkdir($tmpDir, 0775, true);
        }
        $tmpFile = $tmpDir . DIRECTORY_SEPARATOR . 'smk_xlsx_' . bin2hex(random_bytes(8)) . '.xlsx';
        $zip = new ZipArchive();
        if ($zip->open($tmpFile, ZipArchive::OVERWRITE | ZipArchive::CREATE) !== true) {
            throw new \RuntimeException('Gagal membuat file Excel sementara.');
        }
        $zip->addFromString('[Content_Types].xml', $contentTypesXml);
        $zip->addFromString('_rels/.rels', $rootRelsXml);
        $zip->addFromString('xl/workbook.xml', $workbookXml);
        $zip->addFromString('xl/_rels/workbook.xml.rels', $workbookRelsXml);
        $zip->addFromString('xl/styles.xml', $stylesXml);
        $zip->addFromString('xl/worksheets/sheet1.xml', $sheet1Xml);
        $zip->addFromString('xl/worksheets/sheet2.xml', $sheet2Xml);
        $zip->close();

        $binary = (string) file_get_contents($tmpFile);
        @unlink($tmpFile);

        return $binary;
    }
}
