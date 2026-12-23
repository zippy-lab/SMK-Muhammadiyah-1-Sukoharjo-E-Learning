<?php

namespace App\Services;

use App\Models\Certificate;
use Carbon\Carbon;

class CertificateService
{
    /**
     * Issue or retrieve certificate automatically when user completes a course.
     */
    public function issueCertificate($user, string $courseId, string $courseTitle, ?Carbon $startDate = null, ?Carbon $completedDate = null): Certificate
    {
        $startDate = $startDate ?? Carbon::now()->subDays(18);
        $completedDate = $completedDate ?? Carbon::now();

        // Check if certificate already exists
        $existing = Certificate::where('user_id', $user->id)
            ->where('course_id', $courseId)
            ->first();

        if ($existing) {
            return $existing;
        }

        // Generate unique certificate code: SMKM1-YYYY-XXXXX
        $year = $completedDate->format('Y');
        $randomSeq = str_pad((string) rand(100, 99999), 5, '0', STR_PAD_LEFT);
        $code = "SMKM1-{$year}-{$randomSeq}";

        while (Certificate::where('kode_sertifikat', $code)->exists()) {
            $randomSeq = str_pad((string) rand(100, 99999), 5, '0', STR_PAD_LEFT);
            $code = "SMKM1-{$year}-{$randomSeq}";
        }

        // Format dates in Indonesian format, e.g. "01 November 2026"
        $formattedStart = $this->formatIndonesianDate($startDate);
        $formattedEnd = $this->formatIndonesianDate($completedDate);

        return Certificate::create([
            'user_id' => $user->id,
            'course_id' => $courseId,
            'nama_siswa' => $user->name,
            'judul_pembelajaran' => $courseTitle,
            'tanggal_mulai' => $formattedStart,
            'tanggal_selesai' => $formattedEnd,
            'kode_sertifikat' => $code,
        ]);
    }

    /**
     * Format Carbon date to Indonesian month name
     */
    public function formatIndonesianDate(Carbon $date): string
    {
        $months = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember'
        ];

        $day = str_pad($date->day, 2, '0', STR_PAD_LEFT);
        $month = $months[$date->month];
        $year = $date->year;

        return "{$day} {$month} {$year}";
    }

    /**
     * Generate Ultra-HD Certificate PNG (Direct Exact Overlay)
     */
    public function renderImage(Certificate $certificate)
    {
        $pngPath = public_path('images/template-sertifikat.png');
        $jpgPath = public_path('images/template-sertifikat.jpg');

        if (file_exists($pngPath)) {
            $src = imagecreatefrompng($pngPath);
        } elseif (file_exists($jpgPath)) {
            $src = imagecreatefromjpeg($jpgPath);
        } else {
            abort(404, 'Template sertifikat tidak ditemukan.');
        }

        $w = imagesx($src);
        $h = imagesy($src);

        // Native High-Definition Master: 3072 x 2048 px (Ultra HD 300 DPI)
        $targetW = 3072;
        $targetH = 2048;
        $dest = imagecreatetruecolor($targetW, $targetH);
        
        imagealphablending($dest, true);
        imagesavealpha($dest, true);

        // 1. Resample gambar templat utuh asli ke 3072x2048
        imagecopyresampled($dest, $src, 0, 0, 0, 0, $targetW, $targetH, $w, $h);

        // 2. Pasang Logo HD Sekolah tepat di kotak logo (bersihkan dasar dulu agar tidak double)
        $logoPath = public_path('images/logo-smk-mutuharjo.png');
        if (file_exists($logoPath)) {
            $white = imagecolorallocate($dest, 255, 255, 255);
            imagefilledrectangle($dest, 250, 140, 460, 425, $white);

            $logo = imagecreatefrompng($logoPath);
            $lw = imagesx($logo);
            $lh = imagesy($logo);

            $targetLogoH = 276;
            $targetLogoW = (int) ($lw * ($targetLogoH / $lh)); // 203 px
            $targetLogoX = 252;
            $targetLogoY = 144;

            imagecopyresampled($dest, $logo, $targetLogoX, $targetLogoY, 0, 0, $targetLogoW, $targetLogoH, $lw, $lh);
            imagedestroy($logo);
        }

        // 2b. Ganti pita sertifikat lama dengan pita baru (public/images/pita-sertifikat.png)
        $ribbonPath = public_path('images/pita-sertifikat.png');
        if (file_exists($ribbonPath)) {
            // Bersihkan area pita lama sepenuhnya (x: 2330..2840, y: 0..990) dengan interpolasi latar agar tidak tertimpa
            $xStart = 2330;
            $xEnd = 2840;
            $span = $xEnd - $xStart;
            for ($yy = 0; $yy <= 990; $yy++) {
                $cLeft = imagecolorat($dest, $xStart, $yy);
                $cRight = imagecolorat($dest, $xEnd, $yy);
                $r1 = ($cLeft >> 16) & 0xFF; $g1 = ($cLeft >> 8) & 0xFF; $b1 = $cLeft & 0xFF;
                $r2 = ($cRight >> 16) & 0xFF; $g2 = ($cRight >> 8) & 0xFF; $b2 = $cRight & 0xFF;
                for ($xx = $xStart + 1; $xx < $xEnd; $xx++) {
                    $t = ($xx - $xStart) / $span;
                    $rr = (int) round($r1 + ($r2 - $r1) * $t);
                    $gg = (int) round($g1 + ($g2 - $g1) * $t);
                    $bb = (int) round($b1 + ($b2 - $b1) * $t);
                    $col = imagecolorallocate($dest, $rr, $gg, $bb);
                    imagesetpixel($dest, $xx, $yy, $col);
                }
            }

            $ribbon = imagecreatefrompng($ribbonPath);
            $rw = imagesx($ribbon);
            $rh = imagesy($ribbon);
            $targetRibbonH = 995;
            $targetRibbonW = (int) round($rw * ($targetRibbonH / $rh));
            $targetRibbonX = (int) round(2586 - ($targetRibbonW / 2));
            $targetRibbonY = -26;

            imagecopyresampled($dest, $ribbon, $targetRibbonX, $targetRibbonY, 0, 0, $targetRibbonW, $targetRibbonH, $rw, $rh);
            imagedestroy($ribbon);
        }

        // 3. Warna Tipografi Resmi
        $navy = imagecolorallocate($dest, 15, 37, 64);     // #0F2540
        $slate = imagecolorallocate($dest, 30, 41, 59);    // #1E293B
        $gray = imagecolorallocate($dest, 100, 116, 139);  // #64748B

        // Fonts
        $boldFont = public_path('fonts/segoeuib.ttf');
        $regFont = public_path('fonts/segoeui.ttf');

        if (!file_exists($boldFont)) {
            $boldFont = 'C:\\Windows\\Fonts\\arialbd.ttf';
            $regFont = 'C:\\Windows\\Fonts\\arial.ttf';
        }

        // 4. HANYA TULIS 4 DATA DINAMIS SISWA (Tidak menimpa teks bawaan templat)
        
        // Data 1: Nama Siswa (Presisi tepat di atas garis pembatas nama)
        imagettftext($dest, 68, 0, 270, 795, $navy, $boldFont, $certificate->nama_siswa);

        // Data 2: Judul Pembelajaran (Skala ukuran otomatis: besar jika pendek, mengecil agar tidak melewati garis x=1990)
        $courseTitle = trim((string) $certificate->judul_pembelajaran);
        $maxTitleWidth = 1720; // 270 + 1720 = 1990 (tepat batas garis horizontal)
        $titleFontSize = 58;
        while ($titleFontSize > 24) {
            $bbox = imagettfbbox($titleFontSize, 0, $boldFont, $courseTitle);
            $textW = $bbox ? ($bbox[2] - $bbox[0]) : 0;
            if ($textW <= $maxTitleWidth) {
                break;
            }
            $titleFontSize -= 2;
        }
        imagettftext($dest, $titleFontSize, 0, 270, 1360, $navy, $boldFont, $courseTitle);

        // Data 3: Tanggal Mulai (Tepat di bawah label TANGGAL MULAI bawaan)
        imagettftext($dest, 27, 0, 270, 1755, $slate, $regFont, $certificate->tanggal_mulai);

        // Data 4: Tanggal Selesai (Tepat di bawah label TANGGAL SELESAI bawaan)
        imagettftext($dest, 27, 0, 930, 1755, $slate, $regFont, $certificate->tanggal_selesai);

        // Data 5: Kode / No. Verifikasi
        imagettftext($dest, 18, 0, 2400, 1960, $gray, $regFont, "NO. VERIFIKASI: " . $certificate->kode_sertifikat);

        ob_start();
        imagepng($dest, null, 6);
        $imageData = ob_get_clean();

        imagedestroy($src);
        imagedestroy($dest);

        return $imageData;
    }
}
