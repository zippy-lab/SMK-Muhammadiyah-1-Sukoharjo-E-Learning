<?php

namespace App\Services;

class SmartAssistantService
{
    private const INDONESIAN_STOPWORDS = [
        'yang', 'dan', 'di', 'ke', 'dari', 'adalah', 'merupakan', 'untuk', 'dengan',
        'pada', 'atau', 'sebagai', 'ini', 'itu', 'dalam', 'agar', 'oleh', 'tersebut',
        'secara', 'dapat', 'juga', 'karena', 'sehingga', 'yaitu', 'yakni', 'antara',
        'akan', 'sudah', 'telah', 'belum', 'saat', 'ketika', 'jika', 'bila', 'maka',
        'sangat', 'lebih', 'paling', 'satu', 'dua', 'suatu', 'ada', 'tidak', 'bukan',
    ];

    private const AI_PHRASES = [
        'secara umum,',
        'kesimpulannya,',
        'berikut adalah beberapa',
        'pada dasarnya,',
        'selain itu,',
        'dalam konteks ini,',
        'dapat disimpulkan bahwa',
        'penting untuk dicatat',
        'di era digital',
        'oleh karena itu,',
        'dengan kata lain,',
    ];

    /**
     * Evaluasi jawaban uraian siswa: pencocokan kunci jawaban & deteksi jawaban AI.
     */
    public function evaluateEssayAnswer(
        string $studentAnswer,
        string $answerKey,
        int $maxScore = 20,
        int $pasteCount = 0,
        bool $isInstantFill = false,
        int $similarityThreshold = 70,
        bool $aiDetectorEnabled = true,
        string $aiAction = 'warn_review',
        ?int $typingDurationSeconds = null
    ): array {
        $similarityPercentage = $this->calculateSimilarity($studentAnswer, $answerKey);
        if ($typingDurationSeconds !== null && $typingDurationSeconds < 3 && mb_strlen(trim($studentAnswer)) >= 80) {
            $isInstantFill = true;
        }

        $aiDetection = $aiDetectorEnabled
            ? $this->detectAiGenerated($studentAnswer, $pasteCount, $isInstantFill)
            : ['is_ai_generated' => false, 'ai_confidence' => 0, 'ai_reason' => ''];

        $isAiGenerated = $aiDetection['is_ai_generated'];
        if ($isAiGenerated && $aiAction === 'zero_score') {
            $autoScore = 0;
        } elseif ($similarityPercentage >= $similarityThreshold) {
            $autoScore = $maxScore;
        } else {
            $autoScore = (int) round(($similarityPercentage / 100) * $maxScore);
        }

        return [
            'similarity_percentage' => $similarityPercentage,
            'is_ai_generated' => $isAiGenerated,
            'ai_confidence' => $aiDetection['ai_confidence'],
            'ai_reason' => $aiDetection['ai_reason'],
            'auto_score' => $autoScore,
            'final_score' => $autoScore,
            'status_label' => $isAiGenerated
                ? ($aiAction === 'zero_score' ? 'Terindikasi AI (Skor 0)' : 'Terindikasi AI (Perlu Review)')
                : 'Ketikan Asli Siswa',
        ];
    }

    /**
     * Normalisasi teks dan hitung persentase kecocokan kunci jawaban (0-100).
     */
    public function calculateSimilarity(string $studentAnswer, string $answerKey): int
    {
        $tokensStudent = $this->tokenizeAndFilter($studentAnswer);
        $tokensKey = $this->tokenizeAndFilter($answerKey);

        if (empty($tokensKey) || empty($tokensStudent)) {
            return 0;
        }

        // 1. Cosine similarity berbasis frekuensi token
        $freqStudent = array_count_values($tokensStudent);
        $freqKey = array_count_values($tokensKey);
        $allTerms = array_unique(array_merge(array_keys($freqStudent), array_keys($freqKey)));

        $dotProduct = 0.0;
        $magStudent = 0.0;
        $magKey = 0.0;

        foreach ($allTerms as $term) {
            $a = $freqStudent[$term] ?? 0;
            $b = $freqKey[$term] ?? 0;
            $dotProduct += $a * $b;
            $magStudent += $a * $a;
            $magKey += $b * $b;
        }

        $cosineScore = ($magStudent > 0 && $magKey > 0)
            ? ($dotProduct / (sqrt($magStudent) * sqrt($magKey))) * 100
            : 0.0;

        // 2. Kecocokan kata kunci unik dari kunci jawaban
        $uniqueKey = array_keys($freqKey);
        $matched = 0;
        foreach ($uniqueKey as $kw) {
            if (isset($freqStudent[$kw])) {
                $matched++;
            }
        }
        $keywordCoverage = (count($uniqueKey) > 0) ? ($matched / count($uniqueKey)) * 100 : 0.0;

        // 3. similar_text() pada teks ternormalisasi
        $normStudentStr = implode(' ', $tokensStudent);
        $normKeyStr = implode(' ', $tokensKey);
        $similarTextPercent = 0.0;
        similar_text($normStudentStr, $normKeyStr, $similarTextPercent);

        $combined = (int) round(($keywordCoverage * 0.45) + ($cosineScore * 0.30) + ($similarTextPercent * 0.25));

        return max(0, min(100, $combined));
    }

    /**
     * Deteksi indikasi jawaban hasil AI dari sinyal perilaku & pola teks.
     */
    public function detectAiGenerated(string $studentAnswer, int $pasteCount, bool $isInstantFill): array
    {
        $confidence = 0;
        $reasons = [];

        // Sinyal perilaku
        if ($isInstantFill) {
            $confidence += 45;
            $reasons[] = 'Pengisian teks panjang instan (< 2 detik)';
        }
        if ($pasteCount > 0) {
            $confidence += ($pasteCount >= 2 ? 40 : 30);
            $reasons[] = "Terdeteksi aksi paste ({$pasteCount}x)";
        }

        // Sinyal pola teks LLM
        $lower = mb_strtolower($studentAnswer, 'UTF-8');
        $phraseMatches = 0;
        foreach (self::AI_PHRASES as $phrase) {
            if (str_contains($lower, $phrase)) {
                $phraseMatches++;
            }
        }
        if ($phraseMatches >= 1) {
            $confidence += min(35, $phraseMatches * 20);
            $reasons[] = 'Pola bahasa formal khas AI';
        }

        // Markdown bold atau bullet list tidak wajar untuk ketikan manual
        $hasMarkdownBold = (bool) preg_match('/\*\*[^*]+\*\*/', $studentAnswer);
        $hasBulletList = (bool) preg_match('/(^|\n)\s*([-*]|\d+\.)\s+.+:/m', $studentAnswer);
        if ($hasMarkdownBold || $hasBulletList) {
            $confidence += 25;
            $reasons[] = 'Format markdown/bullet list khas output AI';
        }

        $confidence = max(0, min(100, $confidence));
        $isAi = $confidence >= 70;

        return [
            'is_ai_generated' => $isAi,
            'ai_confidence' => $confidence,
            'ai_reason' => count($reasons) > 0
                ? implode(' & ', $reasons)
                : 'Ketikan manual wajar tanpa indikasi paste atau pola AI.',
        ];
    }

    private function tokenizeAndFilter(string $text): array
    {
        $lower = mb_strtolower($text, 'UTF-8');
        $clean = preg_replace('/[^\p{L}\p{N}\s]+/u', ' ', $lower) ?? $lower;
        $words = preg_split('/\s+/', trim($clean)) ?: [];

        return array_values(array_filter($words, function (string $w) {
            return mb_strlen($w) >= 2 && !in_array($w, self::INDONESIAN_STOPWORDS, true);
        }));
    }
}
