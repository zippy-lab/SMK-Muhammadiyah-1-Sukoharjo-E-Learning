<?php

namespace App\Http\Controllers;

use App\Services\LearningImportExportService;
use App\Support\LearningDummyData;
use Exception;
use Illuminate\Http\Request;

class LearningImportExportController extends Controller
{
    protected LearningImportExportService $service;

    public function __construct(LearningImportExportService $service)
    {
        $this->service = $service;
    }

    /**
     * Handle Import file (PDF, Excel .xlsx/.csv, Word .docx, txt/json)
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:pdf,xlsx,xls,csv,docx,doc,txt|max:2048',
            'kelas_target' => 'nullable|string|max:255',
            'status' => 'nullable|in:Terbit,Draf',
        ], [
            'file.required' => 'Silakan pilih file import terlebih dahulu.',
            'file.file' => 'Berkas yang diunggah tidak valid.',
            'file.mimes' => 'Format file tidak didukung. Gunakan file .xlsx, .xls, .csv, .pdf, atau .docx.',
            'file.max' => 'Ukuran file terlalu besar. Batas maksimal ukuran file adalah 2 MB.',
        ]);

        $file = $request->file('file');
        $extension = $file->getClientOriginalExtension();

        try {
            $parsedCourse = $this->service->parseFile($file, $extension);

            $kelasTarget = trim((string) $request->input('kelas_target', ''));
            if ($kelasTarget !== '') {
                $parsedCourse['kelasTarget'] = $kelasTarget;
            }
            $status = trim((string) $request->input('status', ''));
            if (in_array($status, ['Terbit', 'Draf'], true)) {
                $parsedCourse['status'] = $status;
            }

            return response()->json([
                'success' => true,
                'message' => 'Berkas berhasil diimpor menjadi pembelajaran, modul, dan materi!',
                'course' => $parsedCourse
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengimpor berkas: ' . $e->getMessage()
            ], 422);
        }
    }

    /**
     * Handle Export file (CSV, Word .doc, JSON)
     */
    public function export(Request $request)
    {
        $slug = $request->query('slug', 'dasar-database');
        $format = $request->query('format', 'csv');

        $course = LearningDummyData::getCourse($slug);
        if (!$course) {
            // Fallback default course
            $course = [
                'title' => 'Pembelajaran SMK Mutuharjo',
                'slug' => $slug,
                'deskripsi' => 'Kurikulum pembelajaran kejuruan SMK.',
                'modules' => []
            ];
        }

        $exported = $this->service->exportCourse($course, $format);

        return response($exported['content'], 200, [
            'Content-Type' => $exported['mime'],
            'Content-Disposition' => 'attachment; filename="' . $exported['filename'] . '"'
        ]);
    }

    /**
     * Download structure template / sample guide
     */
    public function downloadTemplate(Request $request)
    {
        $format = $request->query('format', 'csv');

        if ($format === 'csv') {
            $csv = "Tipe Baris,Nomor / Indeks,Judul / Nama,Durasi / Soal,Keterangan\n";
            $csv .= "PEMBELAJARAN,-,Pemrograman Berorientasi Objek Lanjut,-,Panduan lengkap konsep OOP di SMK Mutuharjo\n";
            $csv .= "INFO,Kelas Target,X RPL 1,-,Guru: Bpk. Hendra Gunawan\n";
            $csv .= "MODUL,Modul 1,Pewarisan (Inheritance) & Polymorphism,-,Konsep pewarisan sifat class turunan\n";
            $csv .= "MATERI,Topik 1,Pengertian Keyword extends dan super,20 Menit,Mempelajari cara class anak mewarisi atribut class induk\n";
            $csv .= "MATERI,Topik 2,Method Overriding vs Overloading,25 Menit,Perbedaan implementasi method dengan nama yang sama\n";
            $csv .= "KUIS,Kuis Modul 1,Evaluasi Pewarisan & Polymorphism,10 Menit,5 soal pilihan ganda\n";
            $csv .= "MODUL,Modul 2,Interface dan Abstract Class,-,Implementasi abstraksi dalam arsitektur software\n";
            $csv .= "MATERI,Topik 1,Konsep Class Abstract dan Method Tanpa Bodi,20 Menit,Membahas aturan pembuatan class abstract\n";
            $csv .= "MATERI,Topik 2,Keyword implements pada Multi-Interface,30 Menit,Implementasi kontrak interface pada sistem\n";

            return response($csv, 200, [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="template_struktur_pembelajaran.csv"'
            ]);
        }

        // Return PDF sample direct download
        $samplePdfPath = public_path('samples/Contoh_Kurikulum_Pembelajaran_SMK.pdf');
        if (file_exists($samplePdfPath)) {
            return response()->download($samplePdfPath, 'Contoh_Kurikulum_Pembelajaran_SMK.pdf', [
                'Content-Type' => 'application/pdf'
            ]);
        }

        return response()->json(['message' => 'Template tidak ditemukan'], 404);
    }

    /**
     * Download sample Word (.docx) template with real embedded images and native Word table.
     */
    public function downloadWordTemplate()
    {
        $tmpPath = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'contoh_word_' . uniqid() . '.docx';
        $zip = new \ZipArchive();
        if ($zip->open($tmpPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
            return response()->json(['message' => 'Gagal membuat template Word'], 500);
        }

        $zip->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">
  <Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>
  <Default Extension="xml" ContentType="application/xml"/>
  <Default Extension="jpg" ContentType="image/jpeg"/>
  <Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/>
</Types>');

        $zip->addFromString('_rels/.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/>
</Relationships>');

        $zip->addFromString('word/_rels/document.xml.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/image" Target="media/contoh-materi-123.jpg"/>
  <Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/image" Target="media/contoh-soal-123.jpg"/>
</Relationships>');

        $img1 = public_path('images/contoh-materi-123.jpg');
        $img2 = public_path('images/contoh-soal-123.jpg');
        if (file_exists($img1)) {
            $zip->addFile($img1, 'word/media/contoh-materi-123.jpg');
        }
        if (file_exists($img2)) {
            $zip->addFile($img2, 'word/media/contoh-soal-123.jpg');
        }

        $p = fn(string $text) => '<w:p><w:r><w:t xml:space="preserve">' . htmlspecialchars($text, ENT_XML1 | ENT_QUOTES, 'UTF-8') . '</w:t></w:r></w:p>';
        $imgPara = fn(string $rId, int $docPrId, string $name) => '<w:p><w:r><w:drawing><wp:inline distT="0" distB="0" distL="0" distR="0" xmlns:wp="http://schemas.openxmlformats.org/drawingml/2006/wordprocessingDrawing"><wp:extent cx="3429000" cy="2286000"/><wp:docPr id="' . $docPrId . '" name="' . $name . '"/><a:graphic xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main"><a:graphicData uri="http://schemas.openxmlformats.org/drawingml/2006/picture"><pic:pic xmlns:pic="http://schemas.openxmlformats.org/drawingml/2006/picture"><pic:nvPicPr><pic:cNvPr id="' . $docPrId . '" name="' . $name . '"/><pic:cNvPicPr/></pic:nvPicPr><pic:blipFill><a:blip r:embed="' . $rId . '" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"/><a:stretch><a:fillRect/></a:stretch></pic:blipFill><pic:spPr><a:xfrm><a:off x="0" y="0"/><a:ext cx="3429000" cy="2286000"/></a:xfrm><a:prstGeom prst="rect"><a:avLst/></a:prstGeom></pic:spPr></pic:pic></a:graphicData></a:graphic></wp:inline></w:drawing></w:r></w:p>';
        $tbl = '<w:tbl><w:tblPr><w:tblBorders><w:top w:val="single" w:sz="4" w:space="0" w:color="CBD5E1"/><w:bottom w:val="single" w:sz="4" w:space="0" w:color="CBD5E1"/><w:left w:val="single" w:sz="4" w:space="0" w:color="CBD5E1"/><w:right w:val="single" w:sz="4" w:space="0" w:color="CBD5E1"/><w:insideH w:val="single" w:sz="4" w:space="0" w:color="CBD5E1"/><w:insideV w:val="single" w:sz="4" w:space="0" w:color="CBD5E1"/></w:tblBorders></w:tblPr>'
            . '<w:tr><w:tc>' . $p('Elemen') . '</w:tc><w:tc>' . $p('Fungsi Utama') . '</w:tc><w:tc>' . $p('Contoh Penggunaan') . '</w:tc></w:tr>'
            . '<w:tr><w:tc>' . $p('header') . '</w:tc><w:tc>' . $p('Kepala halaman/bagian') . '</w:tc><w:tc>' . $p('Logo dan judul situs') . '</w:tc></w:tr>'
            . '<w:tr><w:tc>' . $p('nav') . '</w:tc><w:tc>' . $p('Daftar tautan navigasi') . '</w:tc><w:tc>' . $p('Menu utama') . '</w:tc></w:tr>'
            . '<w:tr><w:tc>' . $p('main') . '</w:tc><w:tc>' . $p('Konten inti halaman') . '</w:tc><w:tc>' . $p('Artikel atau modul belajar') . '</w:tc></w:tr>'
            . '</w:tbl>';

        $body = $p('JUDUL: Pemrograman Web Dasar - Kelas X')
            . $p('DESKRIPSI: Pengenalan struktur HTML5, blok kode semantik, gambar ilustrasi, dan tabel perbandingan elemen.')
            . $p('KELAS: X RPL 1, X RPL 2')
            . $p('MODUL: Modul 1 - Pengenalan HTML5')
            . $p('MATERI: Struktur Dasar Dokumen HTML')
            . $p('DURASI: 20 Menit')
            . $p('ISI: HTML5 menggunakan elemen semantik agar struktur halaman mudah dibaca oleh browser dan mesin pencari.')
            . $imgPara('rId1', 1, 'contoh-materi-123.jpg')
            . $p('Keterangan Gambar: Ilustrasi struktur layout semantik HTML5')
            . $p('[CODE: html]')
            . $p('<header>')
            . $p('  <h1>Portal Belajar SMK</h1>')
            . $p('  <nav><a href="#materi">Materi</a></nav>')
            . $p('</header>')
            . $p('<main>Konten Utama</main>')
            . $p('[/CODE]')
            . $tbl
            . $p('KUIS: Kuis 1 - Pemahaman HTML5')
            . $p('DURASI: 15 Menit')
            . $p('SOAL: Perhatikan gambar ilustrasi di bawah ini. Tag semantik yang membungkus konten inti halaman adalah...')
            . $imgPara('rId2', 2, 'contoh-soal-123.jpg')
            . $p('A. <section>')
            . $p('B. <main>')
            . $p('C. <aside>')
            . $p('D. <footer>')
            . $p('KUNCI: B')
            . $p('POIN: 10')
            . $p('SOAL: Jelaskan perbedaan fungsi tag <header> dan <nav> pada struktur HTML5!')
            . $p('TIPE: ESAI')
            . $p('POIN: 20')
            . $p('KUNCI: <header> digunakan untuk bagian kepala halaman/artikel (logo, judul), sedangkan <nav> khusus untuk menampung tautan navigasi utama.');

        $zip->addFromString('word/document.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">
  <w:body>' . $body . '<w:sectPr/></w:body>
</w:document>');
        $zip->close();

        return response()->download($tmpPath, 'contoh-format-pembelajaran.docx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ])->deleteFileAfterSend(true);
    }

    /**
     * Download Excel (.xlsx) template with real embedded images mapped to rows 2 and 3.
     */
    public function downloadExcelTemplate()
    {
        $tmpPath = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'template_excel_' . uniqid() . '.xlsx';
        $zip = new \ZipArchive();
        if ($zip->open($tmpPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
            return response()->json(['message' => 'Gagal membuat template Excel'], 500);
        }

        $rows = [
            ['MODUL', 'TIPE', 'JUDUL_ITEM', 'DURASI', 'ISI_ATAU_PERTANYAAN', 'GAMBAR (Sisip Langsung)', 'KODE_PROGRAM', 'TABEL_DATA', 'OPSI_A', 'OPSI_B', 'OPSI_C', 'OPSI_D', 'KUNCI_JAWABAN', 'POIN'],
            ['Modul 1 - Pengenalan HTML5', 'MATERI', 'Struktur Dasar HTML5', '20 Menit', 'HTML5 menyediakan tag semantik seperti header, nav, main, dan footer.', '', '<header><h1>Judul</h1></header>', 'Elemen|Fungsi;<header>|Kepala halaman;<main>|Konten utama', '', '', '', '', '', ''],
            ['Modul 1 - Pengenalan HTML5', 'KUIS_PG', 'Kuis 1 - HTML5', '15 Menit', 'Perhatikan gambar pada baris ini. Tag semantik untuk membungkus konten utama adalah...', '', '', '', '<section>', '<main>', '<aside>', '<footer>', 'B', '10'],
            ['Modul 1 - Pengenalan HTML5', 'KUIS_ESAI', 'Kuis 1 - HTML5', '15 Menit', 'Jelaskan perbedaan fungsi tag <header> dan <nav> pada HTML5!', '', '', '', '', '', '', '', 'header untuk bagian kepala halaman/judul, sedangkan nav untuk daftar tautan navigasi.', '20'],
        ];

        $strings = [];
        $strIndex = [];
        $getStrIdx = function (string $val) use (&$strings, &$strIndex): int {
            if (!isset($strIndex[$val])) {
                $strIndex[$val] = count($strings);
                $strings[] = $val;
            }
            return $strIndex[$val];
        };

        $sheetRowsXml = '';
        $colLetter = fn(int $idx): string => chr(65 + $idx);
        foreach ($rows as $rIdx => $row) {
            $rNum = $rIdx + 1;
            $cellsXml = '';
            foreach ($row as $cIdx => $val) {
                if ($val === '') {
                    continue;
                }
                $sId = $getStrIdx((string) $val);
                $ref = $colLetter($cIdx) . $rNum;
                $cellsXml .= '<c r="' . $ref . '" t="s"><v>' . $sId . '</v></c>';
            }
            $ht = ($rNum === 2 || $rNum === 3) ? ' ht="68" customHeight="1"' : '';
            $sheetRowsXml .= '<row r="' . $rNum . '"' . $ht . '>' . $cellsXml . '</row>';
        }

        $siXml = '';
        foreach ($strings as $s) {
            $siXml .= '<si><t xml:space="preserve">' . htmlspecialchars($s, ENT_XML1 | ENT_QUOTES, 'UTF-8') . '</t></si>';
        }

        $zip->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">
  <Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>
  <Default Extension="xml" ContentType="application/xml"/>
  <Default Extension="jpg" ContentType="image/jpeg"/>
  <Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>
  <Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>
  <Override PartName="/xl/sharedStrings.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sharedStrings+xml"/>
  <Override PartName="/xl/drawings/drawing1.xml" ContentType="application/vnd.openxmlformats-officedocument.drawing+xml"/>
</Types>');

        $zip->addFromString('_rels/.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>
</Relationships>');

        $zip->addFromString('xl/workbook.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">
  <sheets><sheet name="Pembelajaran" sheetId="1" r:id="rId1"/></sheets>
</workbook>');

        $zip->addFromString('xl/_rels/workbook.xml.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>
  <Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/sharedStrings" Target="sharedStrings.xml"/>
</Relationships>');

        $zip->addFromString('xl/sharedStrings.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<sst xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" count="' . count($strings) . '" uniqueCount="' . count($strings) . '">' . $siXml . '</sst>');

        $zip->addFromString('xl/worksheets/sheet1.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">
  <sheetData>' . $sheetRowsXml . '</sheetData>
  <drawing r:id="rId1"/>
</worksheet>');

        $zip->addFromString('xl/worksheets/_rels/sheet1.xml.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/drawing" Target="../drawings/drawing1.xml"/>
</Relationships>');

        $zip->addFromString('xl/drawings/_rels/drawing1.xml.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/image" Target="../media/contoh-materi-123.jpg"/>
  <Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/image" Target="../media/contoh-soal-123.jpg"/>
</Relationships>');

        $anchorXml = fn(int $rowZeroIdx, string $rId, int $id, string $name) => '<xdr:twoCellAnchor editAs="oneCell">'
            . '<xdr:from><xdr:col>5</xdr:col><xdr:colOff>38100</xdr:colOff><xdr:row>' . $rowZeroIdx . '</xdr:row><xdr:rowOff>19050</xdr:rowOff></xdr:from>'
            . '<xdr:to><xdr:col>6</xdr:col><xdr:colOff>0</xdr:colOff><xdr:row>' . ($rowZeroIdx + 1) . '</xdr:row><xdr:rowOff>0</xdr:rowOff></xdr:to>'
            . '<xdr:pic><xdr:nvPicPr><xdr:cNvPr id="' . $id . '" name="' . $name . '"/><xdr:cNvPicPr/></xdr:nvPicPr><xdr:blipFill><a:blip xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships" r:embed="' . $rId . '"/><a:stretch><a:fillRect/></a:stretch></xdr:blipFill><xdr:spPr><a:prstGeom prst="rect"><a:avLst/></a:prstGeom></xdr:spPr></xdr:pic><xdr:clientData/></xdr:twoCellAnchor>';

        $zip->addFromString('xl/drawings/drawing1.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<xdr:wsDr xmlns:xdr="http://schemas.openxmlformats.org/drawingml/2006/spreadsheetDrawing" xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main">'
            . $anchorXml(1, 'rId1', 1, 'contoh-materi-123.jpg')
            . $anchorXml(2, 'rId2', 2, 'contoh-soal-123.jpg')
            . '</xdr:wsDr>');

        $img1 = public_path('images/contoh-materi-123.jpg');
        $img2 = public_path('images/contoh-soal-123.jpg');
        if (file_exists($img1)) {
            $zip->addFile($img1, 'xl/media/contoh-materi-123.jpg');
        }
        if (file_exists($img2)) {
            $zip->addFile($img2, 'xl/media/contoh-soal-123.jpg');
        }

        $zip->close();

        return response()->download($tmpPath, 'template-pembelajaran.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }
}
