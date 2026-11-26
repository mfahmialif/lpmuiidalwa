<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DakungProdiFile extends Model
{
    protected $table = 'dakung_prodi_files';
    protected $guarded = [];

    private const MASK = 0x5B3C8; // 373704
    private const OFFSET = 100000;
    // Fixed: replaced duplicate chars (old: K@23->n, L@47->v, R@51->q) to make all 56 chars unique
    private const CHARS = '7wKyN2xVbT4mQpRsZ9fGcLjnhFdCe1u3t5i6o8gAaBDEHIJvMOPqUWXY';

    public function category()
    {
        return $this->belongsTo(DakungProdiCategory::class, 'dakung_prodi_category_id');
    }

    /**
     * Generate an obfuscated unique short code from ID.
     */
    public static function encodeCode(int $id): string
    {
        $num = ($id ^ self::MASK) + self::OFFSET;
        $base = strlen(self::CHARS);
        $code = '';
        while ($num > 0) {
            $code = self::CHARS[$num % $base] . $code;
            $num = intdiv($num, $base);
        }
        return $code ?: self::CHARS[0];
    }

    /**
     * Decode the short code back to file ID.
     * Returns the first valid candidate. For DB-verified lookups,
     * use decodeCodeCandidates() instead.
     */
    public static function decodeCode(string $code): ?int
    {
        $candidates = self::decodeCodeCandidates($code);
        return $candidates[0] ?? null;
    }

    /**
     * Decode the short code to ALL possible file IDs.
     * Legacy codes with K/R/L may decode to multiple candidate IDs
     * because the old CHARS had duplicate characters at those positions.
     *
     * @return int[] Array of candidate IDs (may be empty)
     */
    public static function decodeCodeCandidates(string $code): array
    {
        $candidates = [];

        // 1. Try direct decode with current (unique) CHARS
        $id = self::decodeChars($code, self::CHARS);
        if ($id !== null) {
            $candidates[] = $id;
        }

        // 2. Fallback: legacy codes may contain K/R/L that were encoded
        //    using the duplicate positions (old pos 23=K, 47=L, 51=R).
        //    In the fixed CHARS those positions are now n/v/q.
        $dupMap = ['K' => 'n', 'R' => 'q', 'L' => 'v'];
        $ambiguousPositions = [];
        for ($i = 0; $i < strlen($code); $i++) {
            if (isset($dupMap[$code[$i]])) {
                $ambiguousPositions[] = $i;
            }
        }

        if (!empty($ambiguousPositions)) {
            // Try all 2^n combinations of replacements
            $combos = 1 << count($ambiguousPositions);
            for ($c = 1; $c < $combos; $c++) { // Start at 1, combo 0 was tried above
                $variant = $code;
                for ($a = 0; $a < count($ambiguousPositions); $a++) {
                    if (($c >> $a) & 1) {
                        $pos = $ambiguousPositions[$a];
                        $variant[$pos] = $dupMap[$code[$pos]];
                    }
                }
                $id = self::decodeChars($variant, self::CHARS);
                if ($id !== null && !in_array($id, $candidates)) {
                    $candidates[] = $id;
                }
            }
        }

        return $candidates;
    }

    /**
     * Core decode helper using a specific character set.
     */
    private static function decodeChars(string $code, string $chars): ?int
    {
        $base = strlen($chars);
        $num = 0;
        $len = strlen($code);
        for ($i = 0; $i < $len; $i++) {
            $pos = strpos($chars, $code[$i]);
            if ($pos === false) {
                return null;
            }
            $num = $num * $base + $pos;
        }
        $num -= self::OFFSET;
        $id = $num ^ self::MASK;
        return ($id > 0 && $id < 2000000000) ? $id : null;
    }

    /**
     * Decode legacy base_convert / Knuth hash code (e.g. '1gr11cz' -> ID 20).
     */
    public static function decodeLegacyCode(string $code): ?int
    {
        try {
            $val = base_convert($code, 36, 10);
            if (!is_numeric($val)) {
                return null;
            }

            if (function_exists('bcmul') && function_exists('bcmod')) {
                $mult = bcmul((string)$val, '2654435761');
                $id = (int) bcmod($mult, '4294967296');
            } else {
                $id = (int) fmod((float)$val * 2654435761.0, 4294967296.0);
            }

            return ($id > 0 && $id < 10000000) ? $id : null;
        } catch (\Throwable $e) {
            return null;
        }
    }

    /**
     * Find DakungProdiFile model by code (supports new cipher, legacy code, and numeric ID).
     * Tries ALL candidate IDs from brute-force decode to handle legacy K/R/L ambiguity.
     */
    public static function findByCode(?string $code): ?self
    {
        if (empty($code)) {
            return null;
        }

        // 1. Direct ID lookup
        if (is_numeric($code)) {
            $file = self::find($code);
            if ($file) {
                return $file;
            }
        }

        // 2. Decode with Base-56 cipher — try ALL candidates against DB
        $candidates = self::decodeCodeCandidates($code);
        foreach ($candidates as $candidateId) {
            $file = self::find($candidateId);
            if ($file) {
                return $file;
            }
        }

        // 3. Decode legacy code (e.g. '1gr11cz')
        $legacyId = self::decodeLegacyCode($code);
        if ($legacyId) {
            $file = self::find($legacyId);
            if ($file) {
                return $file;
            }
        }

        return null;
    }

    const TYPE_DAKUNG_PRODI = 0;
    const TYPE_SK_PENDIRIAN_PRODI = 1;
    const TYPE_KEPUTUSAN_REKTOR = 2;
    const TYPE_SPMI = 3;
    const TYPE_SIKLUS_PPEPP = 4;
    const TYPE_STATUTA = 5;
    const TYPE_RENSTRA = 6;
    const TYPE_RIP = 7;
    const TYPE_RENOP = 8;
    const TYPE_SOTK = 9;
    const TYPE_KURIKULUM_PRODI = 10;
    const TYPE_LAPORAN_BENCHMARKING = 11;
    const TYPE_LAPORAN_EVALUASI_PPEPP = 12;
    const TYPE_PEDOMAN = 13;
    const TYPE_DIFERENSIASI_MISI = 14;

    public static function getModelClassByType(int $type): ?string
    {
        $models = [
            self::TYPE_DAKUNG_PRODI => DakungProdiFile::class,
            self::TYPE_SK_PENDIRIAN_PRODI => SkPendirianProdi::class,
            self::TYPE_KEPUTUSAN_REKTOR => DocumentKeputusanRektor::class,
            self::TYPE_SPMI => DocumentSpmi::class,
            self::TYPE_SIKLUS_PPEPP => DocumentSiklusPpepp::class,
            self::TYPE_STATUTA => DocumentStatutaUiiDalwa::class,
            self::TYPE_RENSTRA => DocumentRenstraUiiDalwa::class,
            self::TYPE_RIP => DocumentRip::class,
            self::TYPE_RENOP => DocumentRenopUiiDalwa::class,
            self::TYPE_SOTK => DocumentSotkUiiDalwa::class,
            self::TYPE_KURIKULUM_PRODI => DocumentKurikulumProdi::class,
            self::TYPE_LAPORAN_BENCHMARKING => DocumentLaporanBanchmarking::class,
            self::TYPE_LAPORAN_EVALUASI_PPEPP => DocumentLaporanEvaluasiPpepp::class,
            self::TYPE_PEDOMAN => DocumentPedoman::class,
            self::TYPE_DIFERENSIASI_MISI => DocumentDiferensiasiMisi::class,
        ];

        return $models[$type] ?? null;
    }

    // Separate unique character set for composite document codes (57 unique chars)
    // The original CHARS has duplicate characters (K, L, R) making it non-reversible for large values.
    // This set is guaranteed unique and used exclusively for document type+id encoding.
    private const DOC_CHARS = '7wKyN2xVbT4mQpRsZ9fGcLjhFdCe1u3t5i6o8gAaBDEHIJMOPUWXYnqvl';
    private const DOC_MASK = 0xA7E3F;
    private const DOC_OFFSET = 200000;

    /**
     * Encode an integer using the fixed DOC_CHARS character set (base-57, no duplicates).
     */
    private static function encodeDocCode(int $id): string
    {
        $num = ($id ^ self::DOC_MASK) + self::DOC_OFFSET;
        $base = strlen(self::DOC_CHARS);
        $code = '';
        while ($num > 0) {
            $code = self::DOC_CHARS[$num % $base] . $code;
            $num = intdiv($num, $base);
        }
        return $code ?: self::DOC_CHARS[0];
    }

    /**
     * Decode a code encoded with DOC_CHARS back to the original integer.
     */
    private static function decodeDocCode(string $code): ?int
    {
        $base = strlen(self::DOC_CHARS);
        $num = 0;
        $len = strlen($code);
        for ($i = 0; $i < $len; $i++) {
            $pos = strpos(self::DOC_CHARS, $code[$i]);
            if ($pos === false) {
                return null;
            }
            $num = $num * $base + $pos;
        }
        $num -= self::DOC_OFFSET;
        $id = $num ^ self::DOC_MASK;
        return ($id > 0 && $id < 2000000000) ? $id : null;
    }

    /**
     * Encode document model type and ID into a composite short code.
     * Uses the fixed DOC_CHARS to avoid the duplicate-character bug.
     */
    public static function encodeDocumentCode(int $type, int $id): string
    {
        $composite = (($type & 0x7F) << 24) | ($id & 0xFFFFFF);
        return self::encodeDocCode($composite);
    }

    /**
     * Decode composite short code to ['type' => int, 'id' => int].
     * Uses the fixed DOC_CHARS to avoid the duplicate-character bug.
     */
    public static function decodeDocumentCode(string $code): ?array
    {
        $composite = self::decodeDocCode($code);
        if (!$composite) {
            return null;
        }

        $type = ($composite >> 24) & 0x7F;
        $id = $composite & 0xFFFFFF;

        return ['type' => $type, 'id' => $id];
    }

    /**
     * Find any document (Dakung or Institution Document) by code.
     * Supports new composite codes, legacy composite codes (e.g. jQ6FU),
     * and DakungProdiFile direct codes.
     */
    public static function findDocumentByCode(?string $code): ?array
    {
        if (empty($code)) {
            return null;
        }

        // 1. Try decode as new composite document code (DOC_CHARS / DOC_MASK)
        $decoded = self::decodeDocumentCode($code);
        if ($decoded) {
            $class = self::getModelClassByType($decoded['type']);
            if ($class) {
                $item = $class::find($decoded['id']);
                if ($item) {
                    return [
                        'type' => $decoded['type'],
                        'model' => $item,
                        'path' => $item->path ?? null,
                        'original_name' => $item->original_name ?? $item->nama ?? $item->name ?? 'document.pdf',
                        'gdrive_file_id' => $item->gdrive_file_id ?? null,
                        'upload_status' => $item->upload_status ?? null,
                    ];
                }
            }
        }

        // 2. Try decode as legacy composite document code (encoded via MASK/OFFSET on CHARS/OLD_CHARS, e.g. 'jQ6FU')
        $candidates = self::decodeCodeCandidates($code);
        foreach ($candidates as $cand) {
            $type = ($cand >> 24) & 0x7F;
            $id = $cand & 0xFFFFFF;
            if ($type > 0 && $id > 0) {
                $class = self::getModelClassByType($type);
                if ($class) {
                    $item = $class::find($id);
                    if ($item) {
                        return [
                            'type' => $type,
                            'model' => $item,
                            'path' => $item->path ?? null,
                            'original_name' => $item->original_name ?? $item->nama ?? $item->name ?? 'document.pdf',
                            'gdrive_file_id' => $item->gdrive_file_id ?? null,
                            'upload_status' => $item->upload_status ?? null,
                        ];
                    }
                }
            }
        }

        // 3. Fallback to legacy dakung file lookup (direct ID, base56 cipher, or base36 Knuth hash)
        $file = self::findByCode($code);
        if ($file) {
            return [
                'type' => self::TYPE_DAKUNG_PRODI,
                'model' => $file,
                'path' => $file->path,
                'original_name' => $file->original_name ?? $file->name,
                'gdrive_file_id' => $file->gdrive_file_id,
                'upload_status' => $file->upload_status,
            ];
        }

        return null;
    }

    public function getShortCodeAttribute()
    {
        return self::encodeCode($this->id);
    }

    public function getServerUrlAttribute()
    {
        return $this->path ? asset($this->path) : null;
    }

    public function getShortUrlAttribute()
    {
        return url('/s/' . $this->short_code);
    }
}
