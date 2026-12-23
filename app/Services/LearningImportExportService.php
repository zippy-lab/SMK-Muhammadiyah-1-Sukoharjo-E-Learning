<?php

namespace App\Services;

use Exception;
use ZipArchive;

class LearningImportExportService
{
    /**
     * Parse structured document (PDF, Excel/CSV, Word/DOCX) into Learning package structure
     */
    public function parseFile($file, string $extension): array
    {
        $extension = strtolower($extension);

        return match ($extension) {
            'pdf' => $this->parsePdf($file),
            'xlsx', 'docx' => $this->parseZipBasedDoc($file, $extension),
            'csv' => $this->parseCsv($file),
            'txt', 'json' => $this->parsePlainText($file),
            default => throw new Exception("Format file .{$extension} tidak didukung. Gunakan PDF, Excel (.xlsx/.csv), atau Word (.docx).")
        };
    }

    /**
     * PDF parser extracting plain text, uncompressing FlateDecode streams if needed
     */
    protected function parsePdf($file): array
    {
        $content = file_get_contents(is_string($file) ? $file : $file->getRealPath());
        $extractedText = '';

        // Extract streams from PDF
        if (preg_match_all('/stream[\r\n]+(.*?)[\r\n]+endstream/s', $content, $matches)) {
            foreach ($matches[1] as $stream) {
                // Try gzuncompress if deflated
                $uncompressed = @gzuncompress($stream);
                if ($uncompressed === false) {
                    $uncompressed = $stream;
                }

                // Extract text from BT ... ET blocks and parenthesis text (Text) Tj or [(T)(e)(x)(t)] TJ
                if (preg_match_all('/\((.*?)\)\s*Tj/s', $uncompressed, $tjMatches)) {
                    $extractedText .= "\n" . implode("\n", $tjMatches[1]);
                }
                if (preg_match_all('/\[(.*?)\]\s*TJ/s', $uncompressed, $tjMatches)) {
                    foreach ($tjMatches[1] as $tjGroup) {
                        if (preg_match_all('/\((.*?)\)/s', $tjGroup, $inner)) {
                            $extractedText .= "\n" . implode('', $inner[1]);
                        }
                    }
                }
            }
        }

        // Fallback: strip PDF metadata and extract literal readable lines
        if (empty(trim($extractedText))) {
            $clean = preg_replace('/<[0-9a-fA-F]+>|\/[A-Za-z0-9_\-]+|obj|endobj|xref|trailer|startxref|[0-9]+\s+[0-9]+\s+R/', ' ', $content);
            $clean = preg_replace('/[^\x20-\x7E\r\n\t]/', '', $clean);
            $extractedText = $clean;
        }

        $extractedText = stripcslashes($extractedText);

        return $this->convertTextToLearningStructure($extractedText);
    }

    /**
     * Parse DOCX or XLSX via ZipArchive
     */
    protected function parseZipBasedDoc($file, string $type): array
    {
        $filePath = is_string($file) ? $file : $file->getRealPath();
        $zip = new ZipArchive();

        if ($zip->open($filePath) !== true) {
            throw new Exception("Gagal membaca berkas {$type}. Berkas mungkin rusak atau diproteksi password.");
        }

        $allText = '';

        if ($type === 'docx') {
            // Read word/_rels/document.xml.rels to map rId -> word/media/...
            $relsMap = [];
            $relsXmlContent = $zip->getFromName('word/_rels/document.xml.rels');
            if ($relsXmlContent) {
                $relsXml = @simplexml_load_string($relsXmlContent);
                if ($relsXml) {
                    foreach ($relsXml->Relationship as $rel) {
                        $rId = (string) ($rel['Id'] ?? '');
                        $target = ltrim((string) ($rel['Target'] ?? ''), '/');
                        if ($rId !== '' && $target !== '') {
                            if (str_starts_with($target, 'media/') || !str_starts_with($target, 'word/')) {
                                $target = 'word/' . ltrim($target, './');
                            }
                            $relsMap[$rId] = $target;
                        }
                    }
                }
            }

            $xmlContent = $zip->getFromName('word/document.xml');
            if ($xmlContent) {
                $dom = new \DOMDocument();
                if (@$dom->loadXML($xmlContent)) {
                    $xpath = new \DOMXPath($dom);
                    $xpath->registerNamespace('w', 'http://schemas.openxmlformats.org/wordprocessingml/2006/main');
                    $xpath->registerNamespace('a', 'http://schemas.openxmlformats.org/drawingml/2006/main');
                    $xpath->registerNamespace('r', 'http://schemas.openxmlformats.org/officeDocument/2006/relationships');
                    $xpath->registerNamespace('v', 'urn:schemas-microsoft-com:vml');

                    $bodyChildren = $xpath->query('//w:body/*');
                    if (!$bodyChildren || $bodyChildren->length === 0) {
                        $bodyChildren = $xpath->query('//w:p');
                    }
                    if ($bodyChildren) {
                        foreach ($bodyChildren as $node) {
                            $localName = $node->localName;
                            if ($localName === 'tbl') {
                                $tblRows = $xpath->query('.//w:tr', $node);
                                $tblLines = [];
                                if ($tblRows) {
                                    foreach ($tblRows as $tr) {
                                        $cells = $xpath->query('.//w:tc', $tr);
                                        $cellVals = [];
                                        if ($cells) {
                                            foreach ($cells as $tc) {
                                                $tParts = $xpath->query('.//w:t', $tc);
                                                $cellText = '';
                                                if ($tParts) {
                                                    foreach ($tParts as $t) {
                                                        $cellText .= $t->textContent;
                                                    }
                                                }
                                                $cellVals[] = trim(preg_replace('/\s+/', ' ', $cellText));
                                            }
                                        }
                                        if (implode('', $cellVals) !== '') {
                                            $tblLines[] = implode(' | ', $cellVals);
                                        }
                                    }
                                }
                                if (!empty($tblLines)) {
                                    $allText .= "[TABEL]\n" . implode("\n", $tblLines) . "\n[/TABEL]\n";
                                }
                            } else {
                                $pText = '';
                                $texts = $xpath->query('.//w:t', $node);
                                if ($texts) {
                                    foreach ($texts as $t) {
                                        $pText .= $t->textContent;
                                    }
                                }
                                if (trim($pText) !== '') {
                                    $allText .= trim($pText) . "\n";
                                }

                                $embedIds = [];
                                $blips = $xpath->query('.//a:blip', $node);
                                if ($blips) {
                                    foreach ($blips as $blip) {
                                        $rid = $blip->getAttributeNS('http://schemas.openxmlformats.org/officeDocument/2006/relationships', 'embed')
                                            ?: $blip->getAttribute('r:embed');
                                        if ($rid !== '') {
                                            $embedIds[] = $rid;
                                        }
                                    }
                                }
                                $vimgs = $xpath->query('.//v:imagedata', $node);
                                if ($vimgs) {
                                    foreach ($vimgs as $vimg) {
                                        $rid = $vimg->getAttributeNS('http://schemas.openxmlformats.org/officeDocument/2006/relationships', 'id')
                                            ?: $vimg->getAttribute('r:id');
                                        if ($rid !== '') {
                                            $embedIds[] = $rid;
                                        }
                                    }
                                }
                                foreach (array_unique($embedIds) as $rid) {
                                    if (isset($relsMap[$rid])) {
                                        $savedUrl = $this->extractImageFromZip($zip, $relsMap[$rid]);
                                        if ($savedUrl) {
                                            $allText .= "[GAMBAR: {$savedUrl}]\n";
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
            }
        } elseif ($type === 'xlsx') {
            $sharedStrings = [];
            $sharedStringsXml = $zip->getFromName('xl/sharedStrings.xml');
            if ($sharedStringsXml) {
                $sDom = new \DOMDocument();
                if (@$sDom->loadXML($sharedStringsXml)) {
                    $sXpath = new \DOMXPath($sDom);
                    $sXpath->registerNamespace('x', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main');
                    $items = $sXpath->query('//x:si');
                    if ($items) {
                        foreach ($items as $item) {
                            $tStr = '';
                            $tNodes = $sXpath->query('.//x:t', $item);
                            if ($tNodes) {
                                foreach ($tNodes as $t) {
                                    $tStr .= $t->textContent;
                                }
                            }
                            $sharedStrings[] = $tStr;
                        }
                    }
                }
            }

            // Extract embedded images from xl/drawings/drawing*.xml mapped by 1-based Excel row number
            $rowImages = [];
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $entryName = $zip->getNameIndex($i);
                if (preg_match('#^xl/drawings/(drawing\d+\.xml)$#i', $entryName, $dm)) {
                    $drawingFile = $dm[1];
                    $dRelsMap = [];
                    $dRelsRaw = $zip->getFromName("xl/drawings/_rels/{$drawingFile}.rels");
                    if ($dRelsRaw) {
                        $dRelsXml = @simplexml_load_string($dRelsRaw);
                        if ($dRelsXml) {
                            foreach ($dRelsXml->Relationship as $rel) {
                                $rId = (string) ($rel['Id'] ?? '');
                                $target = (string) ($rel['Target'] ?? '');
                                if ($rId !== '' && $target !== '') {
                                    $norm = ltrim(str_replace('../', 'xl/', $target), '/');
                                    if (!str_starts_with($norm, 'xl/')) {
                                        $norm = 'xl/media/' . basename($norm);
                                    }
                                    $dRelsMap[$rId] = $norm;
                                }
                            }
                        }
                    }
                    $dRaw = $zip->getFromName($entryName);
                    if ($dRaw) {
                        $dDom = new \DOMDocument();
                        if (@$dDom->loadXML($dRaw)) {
                            $dXpath = new \DOMXPath($dDom);
                            $dXpath->registerNamespace('xdr', 'http://schemas.openxmlformats.org/drawingml/2006/spreadsheetDrawing');
                            $dXpath->registerNamespace('a', 'http://schemas.openxmlformats.org/drawingml/2006/main');
                            $dXpath->registerNamespace('r', 'http://schemas.openxmlformats.org/officeDocument/2006/relationships');
                            $anchors = $dXpath->query('//xdr:twoCellAnchor | //xdr:oneCellAnchor');
                            if ($anchors) {
                                foreach ($anchors as $anchor) {
                                    $fromRows = $dXpath->query('./xdr:from/xdr:row', $anchor);
                                    $rowNum = ($fromRows && $fromRows->length > 0) ? ((int) trim($fromRows->item(0)->textContent)) + 1 : 0;
                                    if ($rowNum <= 0) {
                                        continue;
                                    }
                                    $blips = $dXpath->query('.//a:blip', $anchor);
                                    if ($blips) {
                                        foreach ($blips as $blip) {
                                            $rid = $blip->getAttributeNS('http://schemas.openxmlformats.org/officeDocument/2006/relationships', 'embed')
                                                ?: $blip->getAttribute('r:embed');
                                            if ($rid !== '' && isset($dRelsMap[$rid])) {
                                                $savedUrl = $this->extractImageFromZip($zip, $dRelsMap[$rid]);
                                                if ($savedUrl) {
                                                    $rowImages[$rowNum][] = $savedUrl;
                                                }
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
            }

            // Try structured worksheet parsing from xl/worksheets/sheet1.xml first
            $sheetXmlRaw = $zip->getFromName('xl/worksheets/sheet1.xml');
            if ($sheetXmlRaw) {
                $sheetDom = new \DOMDocument();
                if (@$sheetDom->loadXML($sheetXmlRaw)) {
                    $sheetXpath = new \DOMXPath($sheetDom);
                    $sheetXpath->registerNamespace('x', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main');
                    $sheetRows = [];
                    $rowNodes = $sheetXpath->query('//x:sheetData/x:row');
                    if ($rowNodes) {
                        foreach ($rowNodes as $rowNode) {
                            $rNum = (int) ($rowNode->getAttribute('r') ?: (count($sheetRows) + 1));
                            $rowArr = [];
                            $cells = $sheetXpath->query('./x:c', $rowNode);
                            if ($cells) {
                                foreach ($cells as $cell) {
                                    $ref = $cell->getAttribute('r');
                                    $colLetters = preg_replace('/[^A-Z]/i', '', $ref);
                                    $colIdx = 0;
                                    for ($k = 0; $k < strlen($colLetters); $k++) {
                                        $colIdx = $colIdx * 26 + (ord(strtoupper($colLetters[$k])) - 64);
                                    }
                                    $colIdx = max(0, $colIdx - 1);
                                    $cType = $cell->getAttribute('t');
                                    $val = '';
                                    if ($cType === 's') {
                                        $vNodes = $sheetXpath->query('./x:v', $cell);
                                        $sIdx = ($vNodes && $vNodes->length > 0) ? (int) $vNodes->item(0)->textContent : 0;
                                        $val = $sharedStrings[$sIdx] ?? '';
                                    } elseif ($cType === 'inlineStr') {
                                        $tNodes = $sheetXpath->query('./x:is/x:t', $cell);
                                        $val = ($tNodes && $tNodes->length > 0) ? $tNodes->item(0)->textContent : '';
                                    } else {
                                        $vNodes = $sheetXpath->query('./x:v', $cell);
                                        $val = ($vNodes && $vNodes->length > 0) ? $vNodes->item(0)->textContent : '';
                                    }
                                    $rowArr[$colIdx] = $val;
                                }
                            }
                            if (!empty($rowArr)) {
                                $maxCol = max(array_keys($rowArr));
                                $normalizedRow = [];
                                for ($c = 0; $c <= $maxCol; $c++) {
                                    $normalizedRow[] = $rowArr[$c] ?? '';
                                }
                                $sheetRows[$rNum] = $normalizedRow;
                            }
                        }
                    }

                    if (!empty($sheetRows)) {
                        $zip->close();
                        return $this->parseTabularRows($sheetRows, $rowImages);
                    }
                }
            }

            foreach ($sharedStrings as $ss) {
                if (trim($ss) !== '') {
                    $allText .= trim($ss) . "\n";
                }
            }
        }

        $zip->close();

        if (empty(trim($allText))) {
            throw new Exception("Berkas {$type} tidak memuat teks kurikulum yang dapat dibaca.");
        }

        return $this->convertTextToLearningStructure($allText);
    }

    /**
     * Parse CSV Spreadsheet with dual mode:
     * Mode 1: Multi-column tabular format (Sheet Pembelajaran: judul_pembelajaran, target_kelas, status, nomor_modul, judul_modul, tipe, judul_item, isi_materi / Soal_Kuis)
     * Mode 2: Row-based type format (PEMBELAJARAN, INFO, MODUL, MATERI, KUIS)
     */
    protected function parseCsv($file): array
    {
        $filePath = is_string($file) ? $file : $file->getRealPath();
        $handle = fopen($filePath, 'r');
        if ($handle === false) {
            throw new Exception("Gagal membaca berkas CSV.");
        }

        $rows = [];
        while (($row = fgetcsv($handle, 2000, ',')) !== false) {
            if (!empty($row)) {
                $rows[] = $row;
            }
        }
        fclose($handle);

        if (empty($rows)) {
            throw new Exception("Berkas CSV kosong.");
        }

        // Check header row for tabular columns
        $header = array_map(fn($v) => strtolower(trim((string) preg_replace('/^\xEF\xBB\xBF/', '', $v))), $rows[0]);
        $hasStandardCols = in_array('modul', $header) && in_array('tipe', $header) && in_array('judul_item', $header);
        $hasJudulCol = $hasStandardCols || in_array('judul_pembelajaran', $header) || in_array('judul', $header);

        $title = 'Pengenalan JavaScript Dasar - Kelas X';
        $deskripsi = 'Memahami variabel, tipe data, dan fungsi dasar JavaScript.';
        $kelasTarget = 'X RPL 1, X RPL 2';
        $status = 'Terbit';
        $guru = 'Bpk. Hendra Gunawan';
        $modules = [];
        $quizQuestions = [];
        $currentModule = null;
        $kkm = 75;

        if ($hasJudulCol) {
            // Tabular format parsing
            $colMap = array_flip($header);
            $dataRows = array_slice($rows, 1);

            foreach ($dataRows as $r) {
                if (empty($r)) continue;

                $rTitle = $r[$colMap['judul_pembelajaran'] ?? ($colMap['judul'] ?? -1)] ?? '';
                if (!empty(trim($rTitle))) $title = trim($rTitle);

                $rKelas = $r[$colMap['target_kelas'] ?? ($colMap['kelas'] ?? -1)] ?? '';
                if (!empty(trim($rKelas))) $kelasTarget = trim($rKelas);

                $rStatus = $r[$colMap['status'] ?? -1] ?? '';
                if (!empty(trim($rStatus))) $status = trim($rStatus);

                $rModNum = $r[$colMap['nomor_modul'] ?? -1] ?? '';
                $rModTitle = trim((string) ($r[$colMap['judul_modul'] ?? ($colMap['modul'] ?? -1)] ?? ''));
                $rTipe = strtoupper(trim($r[$colMap['tipe'] ?? -1] ?? 'MATERI'));
                $rItemTitle = trim($r[$colMap['judul_item'] ?? ($colMap['judul_materi'] ?? -1)] ?? '');
                $rDurasi = trim((string) ($r[$colMap['durasi'] ?? -1] ?? '')) ?: '20 Menit';
                $rIsi = trim($r[$colMap['isi_atau_pertanyaan'] ?? ($colMap['isi_materi'] ?? ($colMap['isi'] ?? -1))] ?? '');
                $rGambarUrl = trim((string) ($r[$colMap['gambar_url'] ?? -1] ?? ''));
                $rKodeProgram = trim((string) ($r[$colMap['kode_program'] ?? -1] ?? ''));
                $rTabelData = trim((string) ($r[$colMap['tabel_data'] ?? -1] ?? ''));
                $rPoin = (int) ($r[$colMap['poin'] ?? -1] ?? 10) ?: 10;

                // Soal kuis columns if mixed in single sheet or subsequent section
                $rPertanyaan = trim($r[$colMap['pertanyaan'] ?? -1] ?? '');
                if (empty($rPertanyaan) && stripos($rTipe, 'KUIS') !== false && !empty($rIsi)) {
                    $rPertanyaan = $rIsi;
                }
                if (!empty($rPertanyaan)) {
                    $isEssayRow = stripos($rTipe, 'ESAI') !== false || stripos($rTipe, 'ESSAY') !== false;
                    $kunciVal = trim((string) ($r[$colMap['kunci_jawaban'] ?? ($colMap['jawaban'] ?? -1)] ?? ($isEssayRow ? '' : 'B')));
                    $quizQuestions[] = [
                        'id' => count($quizQuestions) + 1,
                        'num' => count($quizQuestions) + 1,
                        'type' => $isEssayRow ? 'essay' : 'mcq',
                        'question_type' => $isEssayRow ? 'essay' : 'multiple_choice',
                        'question' => $rPertanyaan,
                        'image_url' => $rGambarUrl,
                        'points' => $rPoin,
                        'options' => $isEssayRow ? [] : [
                            trim($r[$colMap['opsi_a'] ?? -1] ?? 'Opsi A'),
                            trim($r[$colMap['opsi_b'] ?? -1] ?? 'Opsi B'),
                            trim($r[$colMap['opsi_c'] ?? -1] ?? 'Opsi C'),
                            trim($r[$colMap['opsi_d'] ?? -1] ?? 'Opsi D'),
                        ],
                        'correctAnswer' => $isEssayRow ? '' : strtoupper(substr($kunciVal, 0, 1)),
                        'answerKey' => $isEssayRow ? $kunciVal : '',
                        'explanation' => $isEssayRow ? $kunciVal : ("Jawaban yang benar adalah opsi " . strtoupper(substr($kunciVal, 0, 1)) . ".")
                    ];
                }

                if (!empty($rModTitle)) {
                    $modKey = $rModNum ? "Modul {$rModNum} • {$rModTitle}" : $rModTitle;
                    if (!$currentModule || $currentModule['title'] !== $modKey) {
                        if ($currentModule) {
                            $modules[] = $currentModule;
                        }
                        $currentModule = [
                            'id' => 'modul-' . (count($modules) + 1),
                            'title' => $modKey,
                            'raw_title' => $rModTitle,
                            'lessons' => []
                        ];
                    }
                }

                if (!empty($rItemTitle)) {
                    if (!$currentModule) {
                        $currentModule = [
                            'id' => 'modul-1',
                            'title' => 'Modul 1 • Dasar Pembelajaran',
                            'lessons' => []
                        ];
                    }

                    if (stripos($rTipe, 'KUIS') !== false) {
                        $existingQuizIdx = null;
                        foreach ($currentModule['lessons'] as $lIdx => $lesItem) {
                            if (($lesItem['type'] ?? '') === 'kuis' && $lesItem['title'] === ('Kuis: ' . $rItemTitle)) {
                                $existingQuizIdx = $lIdx;
                                break;
                            }
                        }
                        if ($existingQuizIdx === null) {
                            $currentModule['lessons'][] = [
                                'id' => 'kuis-' . (count($currentModule['lessons']) + 1),
                                'title' => 'Kuis: ' . $rItemTitle,
                                'status' => 'aktif',
                                'duration' => $rDurasi ?: '10 Menit',
                                'type' => 'kuis',
                                'questionsCount' => count($quizQuestions) > 0 ? count($quizQuestions) : 5,
                                'questions' => $quizQuestions,
                            ];
                        } else {
                            $currentModule['lessons'][$existingQuizIdx]['questions'] = $quizQuestions;
                            $currentModule['lessons'][$existingQuizIdx]['questionsCount'] = count($quizQuestions);
                        }
                    } else {
                        $combinedRaw = $rIsi;
                        if ($rGambarUrl !== '') {
                            $combinedRaw .= "\n\n[GAMBAR: {$rGambarUrl} | {$rItemTitle}]";
                        }
                        if ($rKodeProgram !== '') {
                            $combinedRaw .= "\n\n[CODE: html]\n{$rKodeProgram}\n[/CODE]";
                        }
                        if ($rTabelData !== '') {
                            $tblLines = array_filter(array_map('trim', explode(';', $rTabelData)));
                            if (!empty($tblLines)) {
                                $combinedRaw .= "\n\n[TABEL]\n" . implode("\n", $tblLines) . "\n[/TABEL]";
                            }
                        }
                        $renderedHtml = $this->renderRichContentHtml($combinedRaw ?: "Materi tentang {$rItemTitle}.");
                        $currentModule['lessons'][] = [
                            'id' => 'les-' . (count($currentModule['lessons']) + 1),
                            'title' => $rItemTitle,
                            'status' => count($currentModule['lessons']) === 0 ? 'selesai' : 'aktif',
                            'duration' => $rDurasi ?: '20 Menit',
                            'type' => 'materi',
                            'summary' => substr(strip_tags($renderedHtml), 0, 140) ?: "Materi pokok pembahasan mengenai {$rItemTitle}.",
                            'content' => $renderedHtml
                        ];
                    }
                }
            }
        } else {
            // Row-based key format (PEMBELAJARAN, INFO, MODUL, MATERI, KUIS, SOAL, etc.)
            foreach ($rows as $row) {
                if (empty($row) || count($row) < 3) continue;

                $type = strtoupper(trim($row[0] ?? ''));
                $index = trim($row[1] ?? '');
                $name = trim($row[2] ?? '');
                $duration = trim($row[3] ?? '-');
                $notes = trim($row[4] ?? '');

                if ($type === 'PEMBELAJARAN') {
                    $title = $name;
                    if (!empty($notes)) $deskripsi = $notes;
                } elseif ($type === 'INFO') {
                    if (stripos($index, 'kelas') !== false) {
                        $kelasTarget = $name;
                    } elseif (stripos($index, 'status') !== false) {
                        $status = $name;
                    }
                } elseif ($type === 'MODUL') {
                    if ($currentModule) {
                        $modules[] = $currentModule;
                    }
                    $currentModule = [
                        'id' => 'modul-' . (count($modules) + 1),
                        'title' => $name,
                        'raw_title' => $name,
                        'lessons' => []
                    ];
                } elseif ($type === 'MATERI') {
                    if (!$currentModule) {
                        $currentModule = [
                            'id' => 'modul-1',
                            'title' => 'Modul 1 • Pokok Pembahasan',
                            'lessons' => []
                        ];
                    }
                    $currentModule['lessons'][] = [
                        'id' => 'les-' . (count($currentModule['lessons']) + 1),
                        'title' => $name,
                        'status' => count($currentModule['lessons']) === 0 ? 'selesai' : 'aktif',
                        'duration' => !empty($duration) && $duration !== '-' ? $duration : '20 Menit',
                        'type' => 'materi',
                        'summary' => $notes ?: "Materi kompetensi {$name}.",
                        'content' => "<p class=\"text-sm text-slate-600 leading-relaxed\">" . nl2br(htmlspecialchars($notes ?: "Materi pembelajaran {$name}.")) . "</p>"
                    ];
                } elseif ($type === 'KUIS') {
                    if (!$currentModule) {
                        $currentModule = [
                            'id' => 'modul-1',
                            'title' => 'Modul 1 • Pokok Pembahasan',
                            'lessons' => []
                        ];
                    }
                    $currentModule['lessons'][] = [
                        'id' => 'kuis-' . (count($currentModule['lessons']) + 1),
                        'title' => 'Kuis: ' . $name,
                        'status' => 'aktif',
                        'duration' => !empty($duration) && $duration !== '-' ? $duration : '10 Menit',
                        'type' => 'kuis',
                        'questionsCount' => 5
                    ];
                } elseif ($type === 'SOAL') {
                    $quizQuestions[] = [
                        'id' => count($quizQuestions) + 1,
                        'num' => count($quizQuestions) + 1,
                        'question' => $name,
                        'options' => !empty($notes) ? array_map('trim', explode('|', $notes)) : ['A. Benar', 'B. Salah', 'C. Opsi C', 'D. Opsi D'],
                        'correctAnswer' => !empty($duration) && $duration !== '-' ? $duration : 'C',
                        'explanation' => "Kunci jawaban: " . (!empty($duration) && $duration !== '-' ? $duration : 'C')
                    ];
                }
            }
        }

        if ($currentModule) {
            $modules[] = $currentModule;
        }

        if (empty($modules)) {
            $modules = [
                [
                    'id' => 'modul-1',
                    'title' => 'Modul 1 • Dasar Pembahasan',
                    'lessons' => [
                        [
                            'id' => 'les-1',
                            'title' => 'Materi Pendahuluan',
                            'status' => 'selesai',
                            'duration' => '20 Menit',
                            'type' => 'materi',
                            'summary' => $deskripsi,
                            'content' => "<p class=\"text-sm text-slate-600\">{$deskripsi}</p>"
                        ]
                    ]
                ]
            ];
        }

        $totalLessons = 0;
        foreach ($modules as $mod) {
            $totalLessons += count($mod['lessons'] ?? []);
        }

        return [
            'id' => 'import-' . time(),
            'slug' => strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title), '-')),
            'title' => $title,
            'judul' => $title,
            'deskripsi' => $deskripsi,
            'description' => $deskripsi,
            'kelasTarget' => $kelasTarget,
            'teacher' => $guru,
            'status' => (strtolower($status) === 'draf') ? 'Draf' : 'Terbit',
            'modulCount' => count($modules),
            'itemCount' => $totalLessons > 0 ? $totalLessons : 4,
            'totalSiswa' => 36,
            'updatedAt' => 'Hari ini (Impor Excel)',
            'modules' => $modules,
            'quiz' => [
                'title' => "Kuis Evaluasi: {$title}",
                'timeLimit' => '10 Menit',
                'passingScore' => $kkm,
                'questions' => !empty($quizQuestions) ? $quizQuestions : [
                    [
                        'id' => 1,
                        'num' => 1,
                        'question' => "Kata kunci untuk membuat variabel konstanta di JS adalah...",
                        'options' => ['A. var', 'B. let', 'C. const', 'D. static'],
                        'correctAnswer' => 'C',
                        'explanation' => "Keyword 'const' digunakan untuk mendeklarasikan variabel yang nilainya konstan atau tidak dapat diubah kembali."
                    ]
                ]
            ]
        ];
    }

    /**
     * Parse Plain Text / JSON
     */
    protected function parsePlainText($file): array
    {
        $filePath = is_string($file) ? $file : $file->getRealPath();
        $content = file_get_contents($filePath);

        $json = json_decode($content, true);
        if (is_array($json) && isset($json['title'])) {
            return $this->normalizeLearningStructure($json);
        }

        return $this->convertTextToLearningStructure($content);
    }

    /**
     * Smart heuristic text parser supporting full comprehensive format:
     * - Header: JUDUL PEMBELAJARAN (Judul), DESKRIPSI, TARGET KELAS (Kelas), STATUS (Terbit/Draf)
     * - Modul: MODUL [angka]: [nama modul]
     * - Materi: MATERI: [judul materi] diikuti ISI: [bacaan materi multi-paragraf]
     * - Kuis: KUIS: [judul kuis], KKM: [angka], SOAL [angka]: [pertanyaan], A./B./C./D., JAWABAN: [huruf/teks]
     */
    public function convertTextToLearningStructure(string $rawText): array
    {
        $lines = explode("\n", str_replace(["\r\n", "\r"], "\n", $rawText));
        $cleanLines = [];

        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed !== '') {
                $cleanLines[] = $trimmed;
            }
        }

        if (empty($cleanLines)) {
            throw new Exception("Teks dokumen kosong atau tidak terbaca.");
        }

        $title = 'Pengenalan JavaScript Dasar - Kelas X';
        $deskripsi = 'Memahami variabel, tipe data, dan fungsi dasar JavaScript.';
        $kelasTarget = 'X RPL 1, X RPL 2';
        $status = 'Draf'; // default Draf if omitted per instructions
        $guru = 'Bpk. Hendra Gunawan';
        $kkm = 75;

        $modules = [];
        $currentModule = null;
        $currentLesson = null;
        $currentQuizQuestion = null;
        $quizQuestions = [];

        // State tracker for multi-line capturing
        $captureMode = null; // 'isi_materi' | 'deskripsi' | null

        foreach ($cleanLines as $line) {
            // 1. JUDUL PEMBELAJARAN
            if (preg_match('/^(?:JUDUL PEMBELAJARAN|JUDUL|MAPEL|COURSE|MATA PELAJARAN)\s*[:=]\s*(.+)$/i', $line, $m)) {
                $this->commitPendingItems($currentModule, $currentLesson, $currentQuizQuestion, $quizQuestions);
                $title = trim($m[1]);
                $captureMode = null;
                continue;
            }

            // 2. DESKRIPSI
            if (preg_match('/^(?:DESKRIPSI|RINGKASAN|KETERANGAN)\s*[:=]\s*(.+)$/i', $line, $m)) {
                $this->commitPendingItems($currentModule, $currentLesson, $currentQuizQuestion, $quizQuestions);
                $deskripsi = trim($m[1]);
                $captureMode = 'deskripsi';
                continue;
            }

            // 3. TARGET KELAS
            if (preg_match('/^(?:TARGET KELAS|KELAS TARGET|KELAS)\s*[:=]\s*(.+)$/i', $line, $m)) {
                $this->commitPendingItems($currentModule, $currentLesson, $currentQuizQuestion, $quizQuestions);
                $kelasTarget = trim($m[1]);
                $captureMode = null;
                continue;
            }

            // 4. STATUS (Terbit / Draf)
            if (preg_match('/^(?:STATUS|STATUS PENERBITAN)\s*[:=]\s*(.+)$/i', $line, $m)) {
                $stVal = strtolower(trim($m[1]));
                $status = ($stVal === 'terbit' || $stVal === 'publish') ? 'Terbit' : 'Draf';
                $captureMode = null;
                continue;
            }

            // 5. GURU / PENGAMPU
            if (preg_match('/^(?:GURU|PENGAMPU|GURU PENGAMPU)\s*[:=]\s*(.+)$/i', $line, $m)) {
                $guru = trim($m[1]);
                $captureMode = null;
                continue;
            }

            // 6. KKM (Kriteria Ketuntasan Minimal)
            if (preg_match('/^(?:KKM|PASSING SCORE|BATAS NILAI)\s*[:=]\s*([0-9]+)/i', $line, $m)) {
                $kkm = (int)$m[1];
                $captureMode = null;
                continue;
            }

            // 7. MODUL [angka]: [nama modul]
            if (preg_match('/^(?:MODUL|BAB|MODULE)\s*([0-9IVX]+)?\s*[:\.\-]\s*(.+)$/i', $line, $m) ||
                preg_match('/^\[(?:MODUL|BAB)\]\s*(.+)$/i', $line, $m)) {
                
                $this->commitPendingItems($currentModule, $currentLesson, $currentQuizQuestion, $quizQuestions);
                
                if ($currentModule) {
                    $modules[] = $currentModule;
                }

                $modNum = !empty($m[1]) ? $m[1] : (count($modules) + 1);
                $modTitle = isset($m[2]) ? trim($m[2]) : trim($m[1]);

                $currentModule = [
                    'id' => 'modul-' . (count($modules) + 1),
                    'title' => "Modul {$modNum} • {$modTitle}",
                    'raw_title' => $modTitle,
                    'lessons' => []
                ];
                $captureMode = null;
                continue;
            }

            // 8. MATERI: [judul materi]
            if (preg_match('/^(?:MATERI|TOPIK|LESSON)\s*([0-9\.]+)?\s*[:\.\-]\s*(.+)$/i', $line, $m)) {
                $this->commitPendingItems($currentModule, $currentLesson, $currentQuizQuestion, $quizQuestions);

                if (!$currentModule) {
                    $currentModule = [
                        'id' => 'modul-1',
                        'title' => 'Modul 1 • Dasar Pembelajaran',
                        'raw_title' => 'Dasar Pembelajaran',
                        'lessons' => []
                    ];
                }

                $lesTitle = trim($m[2]);
                $currentLesson = [
                    'id' => 'les-' . (count($currentModule['lessons']) + 1),
                    'title' => $lesTitle,
                    'status' => count($currentModule['lessons']) === 0 ? 'selesai' : 'aktif',
                    'duration' => '20 Menit',
                    'type' => 'materi',
                    'summary' => "Materi pokok mengenai {$lesTitle}.",
                    'content_lines' => []
                ];
                $captureMode = null;
                continue;
            }

            // 9. ISI: [isi bacaan materi]
            if (preg_match('/^(?:ISI|KONTEN|ISI MATERI|BACAAN)\s*[:=]\s*(.+)$/i', $line, $m)) {
                if ($currentLesson) {
                    $currentLesson['content_lines'][] = trim($m[1]);
                    $captureMode = 'isi_materi';
                }
                continue;
            }

            // 10. KUIS: [judul kuis]
            if (preg_match('/^(?:KUIS|QUIZ|EVALUASI|ULANGAN)\s*[:\.\-]?\s*(.+)$/i', $line, $m)) {
                $this->commitPendingItems($currentModule, $currentLesson, $currentQuizQuestion, $quizQuestions);

                if (!$currentModule) {
                    $currentModule = [
                        'id' => 'modul-1',
                        'title' => 'Modul 1 • Dasar Pembelajaran',
                        'raw_title' => 'Dasar Pembelajaran',
                        'lessons' => []
                    ];
                }

                $quizTitle = trim($m[1]);
                $currentModule['lessons'][] = [
                    'id' => 'kuis-' . (count($currentModule['lessons']) + 1),
                    'title' => 'Kuis: ' . $quizTitle,
                    'status' => 'aktif',
                    'duration' => '10 Menit',
                    'type' => 'kuis',
                    'questionsCount' => 5
                ];
                $captureMode = null;
                continue;
            }

            // 11. SOAL [angka]: [pertanyaan kuis]
            if (preg_match('/^(?:SOAL|PERTANYAAN)\s*([0-9]+)?\s*[:\.\-]\s*(.+)$/i', $line, $m)) {
                if ($currentQuizQuestion) {
                    $quizQuestions[] = $this->finalizeQuizQuestion($currentQuizQuestion);
                }

                $qNum = !empty($m[1]) ? (int)$m[1] : (count($quizQuestions) + 1);
                $currentQuizQuestion = [
                    'id' => count($quizQuestions) + 1,
                    'num' => $qNum,
                    'question' => trim($m[2]),
                    'options' => [],
                    'correctAnswer' => 'C',
                    'explanation' => ''
                ];
                $captureMode = null;
                continue;
            }

            // 12. Pilihan Opsi Kuis: A. / B. / C. / D.
            if ($currentQuizQuestion && preg_match('/^([A-Da-d])[\.\)]\s*(.+)$/', $line, $m)) {
                $letter = strtoupper($m[1]);
                $currentQuizQuestion['options'][$letter] = "{$letter}. " . trim($m[2]);
                continue;
            }

            // 12b. Metadata tambahan pada soal kuis / materi: GAMBAR:, [GAMBAR: ...], Keterangan Gambar:, TIPE: ESAI, POIN:
            if (preg_match('/^\[GAMBAR\s*:\s*([^\]\|]+?)(?:\s*\|\s*([^\]]+))?\]$/i', $line, $gm)) {
                $imgUrl = trim($gm[1]);
                if ($currentQuizQuestion) {
                    $currentQuizQuestion['image_url'] = $imgUrl;
                } elseif ($currentLesson) {
                    $currentLesson['content_lines'][] = $line;
                }
                continue;
            }
            if (preg_match('/^Keterangan\s+Gambar\s*[:=]\s*(.+)$/i', $line, $km)) {
                $cap = trim($km[1]);
                if ($currentLesson && !empty($currentLesson['content_lines'])) {
                    $lastIdx = count($currentLesson['content_lines']) - 1;
                    if (preg_match('/^\[GAMBAR\s*:\s*([^\]\|]+)\]$/i', $currentLesson['content_lines'][$lastIdx], $prevGm)) {
                        $currentLesson['content_lines'][$lastIdx] = '[GAMBAR: ' . trim($prevGm[1]) . ' | ' . $cap . ']';
                    }
                }
                continue;
            }
            if ($currentQuizQuestion && preg_match('/^GAMBAR\s*[:=]\s*(.+)$/i', $line, $m)) {
                $currentQuizQuestion['image_url'] = trim($m[1]);
                continue;
            }
            if ($currentQuizQuestion && preg_match('/^TIPE\s*[:=]\s*(ESAI|ESSAY|PG|PILIHAN\s*GANDA)$/i', $line, $m)) {
                $isEsai = in_array(strtoupper(trim($m[1])), ['ESAI', 'ESSAY'], true);
                $currentQuizQuestion['type'] = $isEsai ? 'essay' : 'mcq';
                $currentQuizQuestion['question_type'] = $isEsai ? 'essay' : 'multiple_choice';
                continue;
            }
            if ($currentQuizQuestion && preg_match('/^POIN\s*[:=]\s*(\d+)$/i', $line, $m)) {
                $currentQuizQuestion['points'] = max(1, (int) $m[1]);
                continue;
            }

            // 13. JAWABAN / KUNCI JAWABAN: [C atau teks opsi / rubrik esai]
            if ($currentQuizQuestion && preg_match('/^(?:JAWABAN|KUNCI JAWABAN|KUNCI|ANSWER)\s*[:=]\s*(.+)$/i', $line, $m)) {
                $ansVal = trim($m[1]);
                if (($currentQuizQuestion['type'] ?? 'mcq') === 'essay') {
                    $currentQuizQuestion['answerKey'] = $ansVal;
                    $currentQuizQuestion['explanation'] = $ansVal;
                } else {
                    $currentQuizQuestion['correctAnswer'] = strtoupper(substr($ansVal, 0, 1));
                    $currentQuizQuestion['explanation'] = "Jawaban yang benar adalah pilihan " . $currentQuizQuestion['correctAnswer'] . ".";
                }
                continue;
            }

            // 14. Continuation lines for multi-paragraph capturing
            if ($captureMode === 'isi_materi' && $currentLesson) {
                $currentLesson['content_lines'][] = $line;
                continue;
            } elseif ($captureMode === 'deskripsi') {
                $deskripsi .= ' ' . $line;
                continue;
            }
        }

        // Final commit of pending items
        $this->commitPendingItems($currentModule, $currentLesson, $currentQuizQuestion, $quizQuestions);
        if ($currentModule) {
            $modules[] = $currentModule;
        }

        // If no modules captured, create default
        if (empty($modules)) {
            $modules = [
                [
                    'id' => 'modul-1',
                    'title' => 'Modul 1 • Dasar Sintaks JavaScript',
                    'lessons' => [
                        [
                            'id' => 'm1-1',
                            'title' => 'Variabel let dan const',
                            'status' => 'selesai',
                            'duration' => '15 Menit',
                            'type' => 'materi',
                            'summary' => 'Gunakan let untuk nilai yang dapat berubah, dan const untuk nilai tetap.',
                            'content' => '<p class="text-sm text-slate-600 leading-relaxed">Gunakan let untuk nilai yang dapat berubah, dan const untuk nilai tetap. Deklarasi variabel modern ES6 memberikan cakupan block scope yang aman.</p>'
                        ],
                        [
                            'id' => 'kuis-1',
                            'title' => 'Kuis: Variabel JavaScript',
                            'status' => 'aktif',
                            'duration' => '10 Menit',
                            'type' => 'kuis',
                            'questionsCount' => count($quizQuestions) ?: 1
                        ]
                    ]
                ]
            ];
        }

        // Default quiz question if none extracted
        if (empty($quizQuestions)) {
            $quizQuestions = [
                [
                    'id' => 1,
                    'num' => 1,
                    'question' => 'Kata kunci untuk membuat variabel konstanta di JS adalah...',
                    'options' => ['A. var', 'B. let', 'C. const', 'D. static'],
                    'correctAnswer' => 'C',
                    'explanation' => "Keyword 'const' digunakan untuk mendeklarasikan variabel yang nilainya konstan atau tidak dapat diubah kembali."
                ]
            ];
        }

        // Update questions count in quiz lessons
        foreach ($modules as &$mod) {
            foreach ($mod['lessons'] as &$les) {
                if ($les['type'] === 'kuis') {
                    $les['questionsCount'] = count($quizQuestions);
                }
            }
        }

        $totalLessons = 0;
        foreach ($modules as $mod) {
            $totalLessons += count($mod['lessons'] ?? []);
        }

        return [
            'id' => 'import-' . time(),
            'slug' => strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title), '-')),
            'title' => $title,
            'judul' => $title,
            'deskripsi' => $deskripsi,
            'description' => $deskripsi,
            'kelasTarget' => $kelasTarget,
            'teacher' => $guru,
            'status' => $status,
            'modulCount' => count($modules),
            'itemCount' => $totalLessons > 0 ? $totalLessons : 4,
            'totalSiswa' => 36,
            'updatedAt' => 'Hari ini (Impor)',
            'modules' => $modules,
            'quiz' => [
                'title' => "Kuis Evaluasi: {$title}",
                'timeLimit' => '10 Menit',
                'passingScore' => $kkm,
                'questions' => $quizQuestions
            ]
        ];
    }

    /**
     * Helper to commit pending lesson & quiz question
     */
    protected function commitPendingItems(&$currentModule, &$currentLesson, &$currentQuizQuestion, &$quizQuestions): void
    {
        if ($currentLesson && $currentModule) {
            $contentStr = implode("\n\n", $currentLesson['content_lines'] ?? []);
            if (empty(trim($contentStr))) {
                $contentStr = "Materi pokok pembelajaran mengenai {$currentLesson['title']}. Siswa mempelajari dasar teori, sintaksis kode, dan implementasi latihan terbimbing di SMK Muhammadiyah 1 Sukoharjo.";
            }

            $renderedHtml = $this->renderRichContentHtml($contentStr);
            $currentLesson['summary'] = substr(strip_tags($renderedHtml), 0, 140);
            $currentLesson['content'] = $renderedHtml;
            unset($currentLesson['content_lines']);

            $currentModule['lessons'][] = $currentLesson;
            $currentLesson = null;
        }

        if ($currentQuizQuestion) {
            $quizQuestions[] = $this->finalizeQuizQuestion($currentQuizQuestion);
            $currentQuizQuestion = null;
        }
    }

    /**
     * Finalize quiz question ensuring 4 options format
     */
    protected function finalizeQuizQuestion(array $q): array
    {
        if (($q['type'] ?? 'mcq') === 'essay') {
            return [
                'id' => $q['id'],
                'num' => $q['num'],
                'type' => 'essay',
                'question_type' => 'essay',
                'question' => $q['question'],
                'image_url' => $q['image_url'] ?? '',
                'points' => (int) ($q['points'] ?? 20),
                'options' => [],
                'answerKey' => $q['answerKey'] ?? '',
                'explanation' => $q['explanation'] ?: ($q['answerKey'] ?? '')
            ];
        }

        $opts = [];
        $letters = ['A', 'B', 'C', 'D'];
        foreach ($letters as $l) {
            if (isset($q['options'][$l])) {
                $opts[] = $q['options'][$l];
            } else {
                $opts[] = "{$l}. Opsi {$l}";
            }
        }

        return [
            'id' => $q['id'],
            'num' => $q['num'],
            'type' => 'mcq',
            'question_type' => 'multiple_choice',
            'question' => $q['question'],
            'image_url' => $q['image_url'] ?? '',
            'points' => (int) ($q['points'] ?? 10),
            'options' => $opts,
            'correctAnswer' => $q['correctAnswer'] ?? 'C',
            'explanation' => $q['explanation'] ?: "Pilihan {$q['correctAnswer']} adalah jawaban yang benar."
        ];
    }

    /**
     * Render rich content tags ([GAMBAR:...], [CODE:...], [TABEL]...[/TABEL]) into safe HTML.
     */
    public function renderRichContentHtml(string $rawText): string
    {
        $placeholders = [];
        $makeToken = function (string $html) use (&$placeholders): string {
            $key = '%%RICH_BLOCK_' . count($placeholders) . '%%';
            $placeholders[$key] = $html;
            return "\n{$key}\n";
        };

        // 1. [CODE: bahasa]...[/CODE]
        $processed = preg_replace_callback('/\[CODE(?:\s*:\s*([a-zA-Z0-9_+-]+))?\]([\s\S]*?)\[\/CODE\]/i', function ($m) use ($makeToken) {
            $lang = strtolower(trim($m[1] ?? 'plaintext')) ?: 'plaintext';
            $codeText = htmlspecialchars(trim($m[2]), ENT_QUOTES, 'UTF-8');
            return $makeToken('<pre class="bg-slate-900 text-emerald-400 p-4 rounded-xl font-mono text-xs overflow-x-auto my-3"><code class="language-' . htmlspecialchars($lang, ENT_QUOTES, 'UTF-8') . '">' . $codeText . '</code></pre>');
        }, $rawText);

        // 2. [TABEL]...[/TABEL]
        $processed = preg_replace_callback('/\[TABEL\]([\s\S]*?)\[\/TABEL\]/i', function ($m) use ($makeToken) {
            $lines = array_values(array_filter(array_map('trim', preg_split('/\r?\n/', trim($m[1]))), fn($l) => $l !== ''));
            if (empty($lines)) {
                return '';
            }
            $thead = '';
            $tbody = '';
            foreach ($lines as $idx => $line) {
                $cells = array_map('trim', explode('|', $line));
                if ($idx === 0) {
                    $ths = implode('', array_map(fn($c) => '<th class="border border-slate-200 bg-slate-50 px-3 py-2 text-left font-bold text-slate-700">' . htmlspecialchars($c, ENT_QUOTES, 'UTF-8') . '</th>', $cells));
                    $thead = "<thead><tr>{$ths}</tr></thead>";
                } else {
                    $tds = implode('', array_map(fn($c) => '<td class="border border-slate-200 px-3 py-2 text-slate-600">' . htmlspecialchars($c, ENT_QUOTES, 'UTF-8') . '</td>', $cells));
                    $tbody .= "<tr>{$tds}</tr>";
                }
            }
            return $makeToken('<div class="overflow-x-auto my-3"><table class="w-full border-collapse border border-slate-200 text-xs">' . $thead . '<tbody>' . $tbody . '</tbody></table></div>');
        }, $processed);

        // 3. [GAMBAR: url | caption]
        $processed = preg_replace_callback('/\[GAMBAR\s*:\s*([^\]\|]+?)(?:\s*\|\s*([^\]]+))?\]/i', function ($m) use ($makeToken) {
            $url = htmlspecialchars(trim($m[1]), ENT_QUOTES, 'UTF-8');
            $caption = trim($m[2] ?? '');
            $capHtml = $caption !== '' ? '<figcaption class="text-xs text-slate-500 mt-1.5 italic">' . htmlspecialchars($caption, ENT_QUOTES, 'UTF-8') . '</figcaption>' : '';
            return $makeToken('<figure class="my-4"><img src="' . $url . '" alt="' . htmlspecialchars($caption ?: 'Gambar materi', ENT_QUOTES, 'UTF-8') . '" class="rounded-xl max-h-80 object-contain border border-slate-200 bg-white" />' . $capHtml . '</figure>');
        }, $processed);

        $blocks = preg_split('/\n{2,}/', trim($processed));
        $htmlParts = [];
        foreach ($blocks as $block) {
            $trimmed = trim($block);
            if ($trimmed === '') {
                continue;
            }
            if (isset($placeholders[$trimmed])) {
                $htmlParts[] = $placeholders[$trimmed];
            } else {
                $safe = nl2br(htmlspecialchars($trimmed, ENT_QUOTES, 'UTF-8'));
                foreach ($placeholders as $key => $val) {
                    $safe = str_replace($key, $val, $safe);
                }
                $htmlParts[] = '<p class="text-sm text-slate-600 leading-relaxed">' . $safe . '</p>';
            }
        }

        return implode("\n", $htmlParts);
    }

    /**
     * Extract an embedded image from a DOCX/XLSX ZipArchive to storage/app/public/imports/images/
     */
    protected function extractImageFromZip(ZipArchive $zip, string $zipEntryPath): ?string
    {
        $binary = $zip->getFromName($zipEntryPath);
        if ($binary === false || $binary === '') {
            return null;
        }
        $ext = strtolower(pathinfo($zipEntryPath, PATHINFO_EXTENSION)) ?: 'png';
        if (!in_array($ext, ['png', 'jpg', 'jpeg', 'gif', 'webp', 'svg'], true)) {
            $ext = 'png';
        }
        $dir = storage_path('app/public/imports/images');
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
        $filename = uniqid('imp_', true) . '.' . $ext;
        if (@file_put_contents($dir . DIRECTORY_SEPARATOR . $filename, $binary) === false) {
            return null;
        }
        return '/storage/imports/images/' . $filename;
    }

    /**
     * Parse structured XLSX worksheet rows along with row-mapped embedded images.
     */
    protected function parseTabularRows(array $sheetRows, array $rowImages = []): array
    {
        $rowNums = array_keys($sheetRows);
        if (empty($rowNums)) {
            throw new Exception("Sheet Excel kosong.");
        }
        $headerRowNum = $rowNums[0];
        $header = array_map(fn($v) => strtolower(trim((string) preg_replace('/^\xEF\xBB\xBF/', '', $v))), $sheetRows[$headerRowNum]);
        $colMap = array_flip($header);

        $title = 'Pembelajaran Impor Excel';
        $deskripsi = 'Materi dan evaluasi hasil impor dari berkas Excel.';
        $kelasTarget = 'X RPL 1, X RPL 2';
        $status = 'Terbit';
        $guru = 'Bpk. Hendra Gunawan';
        $modules = [];
        $quizQuestions = [];
        $currentModule = null;

        foreach ($sheetRows as $rNum => $r) {
            if ($rNum === $headerRowNum || empty($r)) {
                continue;
            }
            $rModTitle = trim((string) ($r[$colMap['modul'] ?? ($colMap['judul_modul'] ?? -1)] ?? ''));
            $rTipe = strtoupper(trim((string) ($r[$colMap['tipe'] ?? -1] ?? 'MATERI')));
            $rItemTitle = trim((string) ($r[$colMap['judul_item'] ?? ($colMap['judul_materi'] ?? -1)] ?? ''));
            $rDurasi = trim((string) ($r[$colMap['durasi'] ?? -1] ?? '')) ?: '20 Menit';
            $rIsi = trim((string) ($r[$colMap['isi_atau_pertanyaan'] ?? ($colMap['isi_materi'] ?? -1)] ?? ''));
            $rKode = trim((string) ($r[$colMap['kode_program'] ?? -1] ?? ''));
            $rTabel = trim((string) ($r[$colMap['tabel_data'] ?? -1] ?? ''));
            $rPoin = (int) ($r[$colMap['poin'] ?? -1] ?? 10) ?: 10;
            $embeddedImg = $rowImages[$rNum][0] ?? trim((string) ($r[$colMap['gambar_url'] ?? -1] ?? ''));

            if ($rModTitle !== '' && (!$currentModule || $currentModule['title'] !== $rModTitle)) {
                if ($currentModule) {
                    $modules[] = $currentModule;
                }
                $currentModule = [
                    'id' => 'modul-' . (count($modules) + 1),
                    'title' => $rModTitle,
                    'raw_title' => $rModTitle,
                    'lessons' => [],
                ];
            }

            if (stripos($rTipe, 'KUIS') !== false) {
                $isEssayRow = stripos($rTipe, 'ESAI') !== false || stripos($rTipe, 'ESSAY') !== false;
                $kunciVal = trim((string) ($r[$colMap['kunci_jawaban'] ?? ($colMap['jawaban'] ?? -1)] ?? ($isEssayRow ? '' : 'B')));
                if ($rIsi !== '') {
                    $quizQuestions[] = [
                        'id' => count($quizQuestions) + 1,
                        'num' => count($quizQuestions) + 1,
                        'type' => $isEssayRow ? 'essay' : 'mcq',
                        'question_type' => $isEssayRow ? 'essay' : 'multiple_choice',
                        'question' => $rIsi,
                        'image_url' => $embeddedImg,
                        'points' => $rPoin,
                        'options' => $isEssayRow ? [] : [
                            trim((string) ($r[$colMap['opsi_a'] ?? -1] ?? 'Opsi A')),
                            trim((string) ($r[$colMap['opsi_b'] ?? -1] ?? 'Opsi B')),
                            trim((string) ($r[$colMap['opsi_c'] ?? -1] ?? 'Opsi C')),
                            trim((string) ($r[$colMap['opsi_d'] ?? -1] ?? 'Opsi D')),
                        ],
                        'correctAnswer' => $isEssayRow ? '' : strtoupper(substr($kunciVal, 0, 1)),
                        'answerKey' => $isEssayRow ? $kunciVal : '',
                        'explanation' => $isEssayRow ? $kunciVal : ("Jawaban yang benar adalah opsi " . strtoupper(substr($kunciVal, 0, 1)) . "."),
                    ];
                }
                if ($rItemTitle !== '' && $currentModule) {
                    $existingIdx = null;
                    foreach ($currentModule['lessons'] as $lIdx => $lesItem) {
                        if (($lesItem['type'] ?? '') === 'kuis' && $lesItem['title'] === ('Kuis: ' . $rItemTitle)) {
                            $existingIdx = $lIdx;
                            break;
                        }
                    }
                    if ($existingIdx === null) {
                        $currentModule['lessons'][] = [
                            'id' => 'kuis-' . (count($currentModule['lessons']) + 1),
                            'title' => 'Kuis: ' . $rItemTitle,
                            'status' => 'aktif',
                            'duration' => $rDurasi ?: '10 Menit',
                            'type' => 'kuis',
                            'questionsCount' => count($quizQuestions),
                            'questions' => $quizQuestions,
                        ];
                    } else {
                        $currentModule['lessons'][$existingIdx]['questions'] = $quizQuestions;
                        $currentModule['lessons'][$existingIdx]['questionsCount'] = count($quizQuestions);
                    }
                }
            } elseif ($rItemTitle !== '') {
                if (!$currentModule) {
                    $currentModule = ['id' => 'modul-1', 'title' => 'Modul 1 • Dasar Pembelajaran', 'lessons' => []];
                }
                $combinedRaw = $rIsi;
                if ($embeddedImg !== '') {
                    $combinedRaw .= "\n\n[GAMBAR: {$embeddedImg} | {$rItemTitle}]";
                }
                if ($rKode !== '') {
                    $combinedRaw .= "\n\n[CODE: html]\n{$rKode}\n[/CODE]";
                }
                if ($rTabel !== '') {
                    $tblLines = array_filter(array_map('trim', explode(';', $rTabel)));
                    if (!empty($tblLines)) {
                        $combinedRaw .= "\n\n[TABEL]\n" . implode("\n", $tblLines) . "\n[/TABEL]";
                    }
                }
                $renderedHtml = $this->renderRichContentHtml($combinedRaw ?: "Materi tentang {$rItemTitle}.");
                $currentModule['lessons'][] = [
                    'id' => 'les-' . (count($currentModule['lessons']) + 1),
                    'title' => $rItemTitle,
                    'status' => count($currentModule['lessons']) === 0 ? 'selesai' : 'aktif',
                    'duration' => $rDurasi ?: '20 Menit',
                    'type' => 'materi',
                    'summary' => substr(strip_tags($renderedHtml), 0, 140) ?: "Materi pokok {$rItemTitle}.",
                    'content' => $renderedHtml,
                ];
            }
        }

        if ($currentModule) {
            $modules[] = $currentModule;
        }

        return $this->normalizeLearningStructure([
            'title' => $title,
            'deskripsi' => $deskripsi,
            'kelasTarget' => $kelasTarget,
            'status' => $status,
            'guru' => $guru,
            'modules' => $modules,
            'quizQuestions' => $quizQuestions,
        ]);
    }

    /**
     * Normalizer
     */
    protected function normalizeLearningStructure(array $data): array
    {
        $title = $data['title'] ?? $data['judul'] ?? 'Pembelajaran Terimpor';
        $modules = $data['modules'] ?? [];
        $totalItems = 0;
        foreach ($modules as $m) {
            $totalItems += count($m['lessons'] ?? []);
        }

        return [
            'id' => $data['id'] ?? ('import-' . time()),
            'slug' => $data['slug'] ?? strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title), '-')),
            'title' => $title,
            'judul' => $title,
            'deskripsi' => $data['deskripsi'] ?? $data['description'] ?? 'Diimpor dari dokumen kurikulum.',
            'description' => $data['deskripsi'] ?? $data['description'] ?? 'Diimpor dari dokumen kurikulum.',
            'kelasTarget' => $data['kelasTarget'] ?? 'X RPL 1',
            'teacher' => $data['teacher'] ?? 'Bpk. Hendra Gunawan',
            'status' => $data['status'] ?? 'Terbit',
            'modulCount' => count($modules),
            'itemCount' => $totalItems > 0 ? $totalItems : 4,
            'totalSiswa' => 36,
            'updatedAt' => 'Hari ini (Impor)',
            'modules' => $modules,
            'quiz' => $data['quiz'] ?? []
        ];
    }

    /**
     * Export learning package as structured CSV / HTML Word / PDF string
     */
    public function exportCourse(array $course, string $format = 'csv'): array
    {
        $format = strtolower($format);

        if ($format === 'csv') {
            $output = fopen('php://temp', 'r+');
            // Two-table / comprehensive CSV format
            fputcsv($output, ['judul_pembelajaran', 'target_kelas', 'status', 'nomor_modul', 'judul_modul', 'tipe', 'judul_item', 'isi_materi', 'pertanyaan', 'opsi_a', 'opsi_b', 'opsi_c', 'opsi_d', 'jawaban']);

            $pTitle = $course['title'] ?? $course['judul'] ?? 'Pembelajaran';
            $pKelas = $course['kelasTarget'] ?? 'X RPL 1';
            $pStatus = $course['status'] ?? 'Terbit';

            foreach (($course['modules'] ?? []) as $mIdx => $module) {
                foreach (($module['lessons'] ?? []) as $lIdx => $lesson) {
                    fputcsv($output, [
                        $pTitle,
                        $pKelas,
                        $pStatus,
                        $mIdx + 1,
                        $module['title'],
                        strtoupper($lesson['type'] ?? 'MATERI'),
                        $lesson['title'],
                        strip_tags($lesson['content'] ?? $lesson['summary'] ?? ''),
                        '', '', '', '', '', ''
                    ]);
                }
            }

            // Export quiz questions rows
            foreach (($course['quiz']['questions'] ?? []) as $q) {
                fputcsv($output, [
                    $pTitle,
                    $pKelas,
                    $pStatus,
                    '',
                    '',
                    'KUIS_SOAL',
                    '',
                    '',
                    $q['question'] ?? '',
                    $q['options'][0] ?? '',
                    $q['options'][1] ?? '',
                    $q['options'][2] ?? '',
                    $q['options'][3] ?? '',
                    $q['correctAnswer'] ?? 'C'
                ]);
            }

            rewind($output);
            $csvData = stream_get_contents($output);
            fclose($output);

            return [
                'content' => $csvData,
                'mime' => 'text/csv',
                'filename' => ($course['slug'] ?? 'pembelajaran') . '-kurikulum.csv'
            ];
        }

        if ($format === 'docx' || $format === 'word') {
            $html = '<html><head><meta charset="utf-8"><title>' . htmlspecialchars($course['title'] ?? 'Kurikulum') . '</title>';
            $html .= '<style>body{font-family:Arial,sans-serif;line-height:1.6;color:#1e293b;padding:30px;} h1{color:#1d4ed8;margin-bottom:4px;} h2{color:#334155;border-bottom:2px solid #e2e8f0;padding-bottom:6px;margin-top:24px;} ul{margin-top:6px;padding-left:20px;} li{margin-bottom:6px;} .badge{display:inline-block;padding:2px 8px;background:#e0f2fe;color:#0369a1;border-radius:4px;font-size:12px;font-weight:bold;} .meta{color:#64748b;font-size:13px;margin-bottom:20px;} .quiz-box{background:#fef3c7;border:1px solid #fde68a;padding:12px;border-radius:8px;margin-top:10px;}</style>';
            $html .= '</head><body>';
            $html .= '<h1>' . htmlspecialchars($course['title'] ?? $course['judul']) . '</h1>';
            $html .= '<p class="meta"><strong>SMK Muhammadiyah 1 Sukoharjo</strong> • Kelas Target: ' . htmlspecialchars($course['kelasTarget'] ?? 'X RPL 1') . ' • Status: ' . htmlspecialchars($course['status'] ?? 'Terbit') . ' • Pengampu: ' . htmlspecialchars($course['teacher'] ?? 'Bpk. Hendra Gunawan') . '</p>';
            $html .= '<p>' . htmlspecialchars($course['deskripsi'] ?? $course['description'] ?? '') . '</p>';

            foreach (($course['modules'] ?? []) as $module) {
                $html .= '<h2>' . htmlspecialchars($module['title']) . '</h2>';
                $html .= '<ul>';
                foreach (($module['lessons'] ?? []) as $lesson) {
                    $html .= '<li><strong>' . htmlspecialchars($lesson['title']) . '</strong> (' . htmlspecialchars($lesson['type'] ?? 'materi') . ' - ' . htmlspecialchars($lesson['duration'] ?? '15 Menit') . ')<br><div style="color:#475569;font-size:13px;margin-top:4px;">' . ($lesson['content'] ?? htmlspecialchars($lesson['summary'] ?? '')) . '</div></li>';
                }
                $html .= '</ul>';
            }

            if (!empty($course['quiz']['questions'])) {
                $html .= '<h2>Evaluasi Kuis (KKM: ' . ($course['quiz']['passingScore'] ?? 75) . ')</h2>';
                foreach ($course['quiz']['questions'] as $q) {
                    $html .= '<div class="quiz-box">';
                    $html .= '<strong>Soal ' . ($q['num'] ?? 1) . ': ' . htmlspecialchars($q['question']) . '</strong><br>';
                    foreach (($q['options'] ?? []) as $opt) {
                        $html .= '<div style="margin-left:15px;">• ' . htmlspecialchars($opt) . '</div>';
                    }
                    $html .= '<div style="color:#b45309;font-weight:bold;margin-top:5px;">Kunci Jawaban: ' . htmlspecialchars($q['correctAnswer'] ?? 'C') . '</div>';
                    $html .= '</div>';
                }
            }

            $html .= '</body></html>';

            return [
                'content' => $html,
                'mime' => 'application/msword',
                'filename' => ($course['slug'] ?? 'pembelajaran') . '-kurikulum.doc'
            ];
        }

        return [
            'content' => json_encode($course, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
            'mime' => 'application/json',
            'filename' => ($course['slug'] ?? 'pembelajaran') . '-kurikulum.json'
        ];
    }
}
