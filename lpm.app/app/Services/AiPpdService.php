<?php

namespace App\Services;

use PhpOffice\PhpSpreadsheet\IOFactory;

class AiPpdService
{
    public const CPL_VARS = ['CPL1', 'CPL2', 'CPL3', 'CPL4', 'CPL5', 'CPL9', 'CPL10', 'CPL15', 'CPL16'];

    public function dataPath(): string
    {
        return storage_path('app/ai-ppd/fcm_data.json');
    }

    public function backupPath(): string
    {
        return storage_path('app/ai-ppd/fcm_data_backup.json');
    }

    /**
     * Nilai default pengaturan tampilan & parameter yang dapat dikelola dari backend.
     */
    public function defaultSettings(array $meta = []): array
    {
        return [
            'judul' => $meta['judul'] ?? 'Penambangan Data Pendidikan Berbasis Fuzzy C-Means untuk Profiling Ketercapaian CPL dan Dashboard Asesmen Cerdas pada Program Studi PAI UII Dalwa',
            'heading' => 'Dashboard Asesmen Cerdas CPL Prodi PAI',
            'subjudul' => 'Data Riil Angkatan 2025 (14 MK, 9 CPL Terukur)',
            'is_published' => true,
            'show_mahasiswa' => true,
            'show_galeri' => true,
            'ambang_tercapai' => 75,
            'ambang_cukup' => 65,
            'target_prodi' => 75,
            'narasi_mode' => 'auto',
            'narasi_custom' => '',
        ];
    }

    /**
     * Memuat fcm_data.json beserta pengaturan default yang sudah digabung.
     */
    public function loadData(): array
    {
        $path = $this->dataPath();
        if (!file_exists($path)) {
            abort(500, 'File data AI-PPD belum tersedia di storage/app/ai-ppd/fcm_data.json.');
        }

        $decoded = json_decode(file_get_contents($path), true);
        if (!is_array($decoded)) {
            abort(500, 'Format fcm_data.json tidak valid.');
        }

        $decoded['settings'] = array_merge(
            $this->defaultSettings($decoded['meta'] ?? []),
            $decoded['settings'] ?? []
        );

        return $decoded;
    }

    /**
     * Menyimpan perubahan data secara atomik dan membuat backup awal otomatis bila belum ada.
     */
    public function saveData(array $data): void
    {
        $path = $this->dataPath();
        $backup = $this->backupPath();

        if (!file_exists($backup) && file_exists($path)) {
            copy($path, $backup);
        }

        $dir = dirname($path);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $json = json_encode($data, JSON_UNESCAPED_UNICODE);
        if ($json === false) {
            throw new \RuntimeException('Gagal melakukan encode JSON AI-PPD.');
        }

        file_put_contents($path, $json, LOCK_EX);
    }

    /**
     * Mengembalikan data ke snapshot awal sebelum diedit dari backend.
     */
    public function resetToBackup(): bool
    {
        $backup = $this->backupPath();
        if (!file_exists($backup)) {
            return false;
        }

        return copy($backup, $this->dataPath());
    }

    /**
     * Menghitung ulang metrik agregat & narasi dari baris mahasiswa dan pengaturan aktif.
     */
    public function prepareForDisplay(array $data): array
    {
        $settings = $data['settings'];
        $ambang = (float) ($settings['ambang_tercapai'] ?? 75);
        $cukup = (float) ($settings['ambang_cukup'] ?? 65);
        $target = (float) ($settings['target_prodi'] ?? 75);

        $hasil = &$data['hasil'];
        $mhs = $hasil['Hasil_Mahasiswa'] ?? [];
        $nAkhir = count($mhs);

        // Sinkronkan Rata_CPL per mahasiswa bila skor CPL diedit di backend
        foreach ($mhs as &$row) {
            $sumCplRow = 0.0;
            foreach (self::CPL_VARS as $cpl) {
                $sumCplRow += (float) ($row[$cpl] ?? 0);
            }
            $row['Rata_CPL'] = round($sumCplRow / count(self::CPL_VARS), 2);
        }
        unset($row);
        $hasil['Hasil_Mahasiswa'] = $mhs;

        // Sinkronkan Rek_Mahasiswa dari Hasil_Mahasiswa
        $rekMap = [];
        foreach ($mhs as $row) {
            $rekMap[$row['ID']] = [
                'ID' => $row['ID'],
                'Kelas' => $row['Kelas'],
                'Status' => $row['Status'],
                'u_max' => $row['u_max'],
                'Rekomendasi' => $row['Rekomendasi'] ?? '',
            ];
        }
        $hasil['Rek_Mahasiswa'] = array_values($rekMap);

        // Hitung ulang Ukuran_Klaster
        $orderStatus = array_values(array_unique(array_merge(
            array_map(fn ($c) => $c['Klaster'], $hasil['Centroid'] ?? []),
            array_map(fn ($m) => $m['Status'], $mhs)
        )));
        $ukuranBaru = [];
        foreach ($orderStatus as $st) {
            $sub = array_values(array_filter($mhs, fn ($m) => ($m['Status'] ?? '') === $st));
            $cnt = count($sub);
            if ($cnt === 0) {
                continue;
            }
            $ukuranBaru[] = [
                'Status' => $st,
                'n' => $cnt,
                'Persen' => $nAkhir > 0 ? round(100 * $cnt / $nAkhir, 1) : 0,
                'Rata_CPL' => round(array_sum(array_map(fn ($x) => (float) $x['Rata_CPL'], $sub)) / $cnt, 2),
                'Kehadiran' => round(array_sum(array_map(fn ($x) => (float) $x['Kehadiran'], $sub)) / $cnt, 1),
                'Rata_u_max' => round(array_sum(array_map(fn ($x) => (float) $x['u_max'], $sub)) / $cnt, 3),
                'IPK_Sementara' => round(array_sum(array_map(fn ($x) => (float) ($x['IPK_Sementara'] ?? 0), $sub)) / $cnt, 2),
            ];
        }
        $hasil['Ukuran_Klaster'] = $ukuranBaru;

        // Hitung ulang Tabulasi Silang Kelas & JK
        $hasil['Silang_Kelas'] = $this->buildCrossTab($mhs, 'Kelas');
        $hasil['Silang_JK'] = $this->buildCrossTab($mhs, 'JK');

        // Hitung ulang Ketercapaian_CPL sesuai ambang & target terbaru
        $capai = $hasil['Ketercapaian_CPL'] ?? [];
        if ($nAkhir > 0 && count($capai) > 0) {
            foreach ($capai as &$cp) {
                $col = $cp['CPL'];
                $vals = array_map(fn ($m) => (float) ($m[$col] ?? 0), $mhs);
                $rata = array_sum($vals) / $nAkhir;
                $pctTercapai = 100.0 * count(array_filter($vals, fn ($v) => $v >= $ambang)) / $nAkhir;
                $pctBelum = 100.0 * count(array_filter($vals, fn ($v) => $v < $cukup)) / $nAkhir;
                $gap = $pctTercapai - $target;

                $cp['Rata'] = round($rata, 2);
                $cp['Pct_Tercapai'] = round($pctTercapai, 1);
                $cp['Pct_Belum'] = round($pctBelum, 1);
                $cp['Gap'] = round($gap, 1);
                $cp['Status_CPL'] = $pctTercapai >= $target
                    ? 'Tercapai'
                    : ($pctTercapai >= ($target - 15) ? 'Cukup' : 'Belum Tercapai');
            }
            unset($cp);

            // Hitung ulang Indeks Prioritas relatif (50% defisit gap, 30% defisit skor, 20% defisit keterlaksanaan & keteraturan)
            $gapsNeg = array_map(fn ($c) => -(float) $c['Gap'], $capai);
            $rataNeg = array_map(fn ($c) => -(float) $c['Rata'], $capai);
            $ketNeg = array_map(fn ($c) => -(float) ($c['Keterlaksanaan_MK'] ?? 0), $capai);
            $ktrNeg = array_map(fn ($c) => -(float) ($c['Keteraturan_MK'] ?? 0), $capai);

            $nGap = $this->minMaxNorm($gapsNeg);
            $nRata = $this->minMaxNorm($rataNeg);
            $nKet = $this->minMaxNorm($ketNeg);
            $nKtr = $this->minMaxNorm($ktrNeg);

            foreach ($capai as $i => &$cp) {
                $idx = round(0.5 * $nGap[$i] + 0.3 * $nRata[$i] + 0.2 * (0.5 * $nKet[$i] + 0.5 * $nKtr[$i]), 3);
                $cp['Indeks_Prioritas'] = $idx;
                $cp['Kategori_Prioritas'] = $idx > 0.66 ? 'Tinggi' : ($idx > 0.33 ? 'Sedang' : 'Rendah');
            }
            unset($cp);

            usort($capai, fn ($a, $b) => $b['Indeks_Prioritas'] <=> $a['Indeks_Prioritas']);
            foreach ($capai as $rank => &$cp) {
                $cp['Ranking'] = $rank + 1;
            }
            unset($cp);
            $hasil['Ketercapaian_CPL'] = $capai;

            // Sinkronkan Ranking & % Tercapai ke Rek_CPL (tetap jaga tindakan yang sudah diedit admin)
            $capaiMap = [];
            foreach ($capai as $c) {
                $capaiMap[$c['CPL']] = $c;
            }
            foreach ($hasil['Rek_CPL'] as &$rc) {
                if (isset($capaiMap[$rc['CPL']])) {
                    $c = $capaiMap[$rc['CPL']];
                    $rc['Ranking'] = $c['Ranking'];
                    $rc['Pct_Tercapai'] = $c['Pct_Tercapai'];
                    $rc['Pct_Belum'] = $c['Pct_Belum'];
                    $rc['Indeks_Prioritas'] = $c['Indeks_Prioritas'];
                    $rc['Kategori_Prioritas'] = $c['Kategori_Prioritas'];
                }
            }
            unset($rc);
            usort($hasil['Rek_CPL'], fn ($a, $b) => $a['Ranking'] <=> $b['Ranking']);
        }

        // Hitung ringkasan & narasi
        $summary = $this->buildSummary($data, $ambang, $target);
        $data['meta']['judul'] = $settings['judul'];

        return [$data, $summary];
    }

    private function buildCrossTab(array $mhs, string $groupKey): array
    {
        $groups = [];
        foreach ($mhs as $m) {
            $k = (string) ($m[$groupKey] ?? '-');
            $groups[$k][] = $m;
        }
        ksort($groups);

        $rows = [];
        foreach ($groups as $cat => $items) {
            $n = count($items);
            $cnt = ['Unggul' => 0, 'Tercapai' => 0, 'Cukup' => 0];
            foreach ($items as $it) {
                $st = $it['Status'] ?? '';
                if (strpos($st, 'Unggul') === 0) {
                    $cnt['Unggul']++;
                } elseif (strpos($st, 'Tercapai') === 0) {
                    $cnt['Tercapai']++;
                } else {
                    $cnt['Cukup']++;
                }
            }
            $rows[] = [
                'Kategori' => $cat,
                'Unggul' => $n > 0 ? round(100 * $cnt['Unggul'] / $n, 1) : 0,
                'Tercapai' => $n > 0 ? round(100 * $cnt['Tercapai'] / $n, 1) : 0,
                'Cukup' => $n > 0 ? round(100 * $cnt['Cukup'] / $n, 1) : 0,
                'n' => $n,
            ];
        }

        return $rows;
    }

    private function minMaxNorm(array $vals): array
    {
        if (empty($vals)) {
            return [];
        }
        $min = min($vals);
        $max = max($vals);
        $diff = $max - $min;
        if ($diff == 0.0) {
            return array_fill(0, count($vals), 0.0);
        }

        return array_map(fn ($v) => ($v - $min) / $diff, $vals);
    }

    private function buildSummary(array $data, float $ambang, float $target): array
    {
        $hasil = $data['hasil'];
        $settings = $data['settings'];
        $mhs = $hasil['Hasil_Mahasiswa'] ?? [];
        $capai = $hasil['Ketercapaian_CPL'] ?? [];
        $cent = $hasil['Centroid'] ?? [];
        $ranah = $hasil['Ranah_Kelas'] ?? [];
        $silangKelas = $hasil['Silang_Kelas'] ?? [];
        $kor = $hasil['Korelasi_CPL'] ?? [];

        $nAkhir = count($mhs);
        $unggulTercapai = 0;
        $cukupBelum = 0;
        $zonaTransisi = 0;
        $sumHadir = 0.0;
        $sumCpl = 0.0;

        foreach ($mhs as $row) {
            $st = $row['Status'] ?? '';
            if (strpos($st, 'Unggul') === 0 || strpos($st, 'Tercapai') === 0) {
                $unggulTercapai++;
            } else {
                $cukupBelum++;
            }
            if ((float) ($row['u_max'] ?? 1) <= 0.5) {
                $zonaTransisi++;
            }
            $sumHadir += (float) ($row['Kehadiran'] ?? 0);
            $sumCpl += (float) ($row['Rata_CPL'] ?? 0);
        }

        $meanH = $nAkhir > 0 ? $sumHadir / $nAkhir : 0;
        $meanC = $nAkhir > 0 ? $sumCpl / $nAkhir : 0;
        $num = 0.0;
        $denH = 0.0;
        $denC = 0.0;
        foreach ($mhs as $row) {
            $dh = (float) ($row['Kehadiran'] ?? 0) - $meanH;
            $dc = (float) ($row['Rata_CPL'] ?? 0) - $meanC;
            $num += $dh * $dc;
            $denH += $dh * $dh;
            $denC += $dc * $dc;
        }
        $korHadirCpl = ($denH > 0 && $denC > 0) ? $num / sqrt($denH * $denC) : 0;

        $minKorCpl = 1.0;
        foreach ($kor as $row) {
            foreach ($row as $k => $v) {
                if ($k !== 'CPL' && is_numeric($v)) {
                    $minKorCpl = min($minKorCpl, (float) $v);
                }
            }
        }

        $cplMemenuhiTarget = 0;
        $minPctCpl = 100.0;
        $maxPctCpl = 0.0;
        foreach ($capai as $c) {
            $pct = (float) ($c['Pct_Tercapai'] ?? 0);
            if ($pct >= $target) {
                $cplMemenuhiTarget++;
            }
            $minPctCpl = min($minPctCpl, $pct);
            $maxPctCpl = max($maxPctCpl, $pct);
        }

        $top3Cpl = array_slice($capai, 0, 3);
        $top3Names = implode(', ', array_map(fn ($x) => $x['CPL'], $top3Cpl));
        $avgKeteraturanTop3 = count($top3Cpl) > 0
            ? array_sum(array_map(fn ($x) => (float) ($x['Keteraturan_MK'] ?? 0), $top3Cpl)) / count($top3Cpl)
            : 0;

        $kelasAvg = [];
        foreach ($ranah as $r) {
            $avg = (((float) $r['Sikap']) + ((float) $r['Pengetahuan']) + ((float) $r['Keterampilan'])) / 3;
            $kelasAvg[] = ['Kelas' => $r['Kelas'], 'Avg' => $avg];
        }
        usort($kelasAvg, fn ($a, $b) => $b['Avg'] <=> $a['Avg']);
        $kelasTop = $kelasAvg[0] ?? ['Kelas' => '-', 'Avg' => 0];
        $kelasBot = end($kelasAvg) ?: ['Kelas' => '-', 'Avg' => 0];

        $pctPutriUnggul = 0;
        foreach ($silangKelas as $sk) {
            if (($sk['Kategori'] ?? '') === 'P') {
                $pctPutriUnggul = (float) ($sk['Unggul'] ?? 0);
            }
        }

        $ukuran = $hasil['Ukuran_Klaster'] ?? [];
        $komposisiTeks = implode(', ', array_map(
            fn ($u) => sprintf('%s %d orang (%s%%)', $u['Status'], (int) $u['n'], number_format((float) $u['Persen'], 1, ',', '.')),
            $ukuran
        ));
        $lastCent = end($cent) ?: ['Klaster' => '-', 'Kehadiran' => 0];

        $narasiAuto = [
            sprintf('Model FCM (c = 3, m = 2,0) membagi %d mahasiswa menjadi %s.', $nAkhir, $komposisiTeks),
            sprintf(
                'Komponen utama pertama (PC1) menjelaskan %s%% variansi; korelasi antar-CPL ≥ %s. Klaster terutama dibedakan oleh TINGKAT capaian menyeluruh, bukan oleh pola CPL tertentu.',
                number_format((float) ($data['meta']['pc1_var'] ?? 0), 1, ',', '.'),
                number_format($minKorCpl, 2, ',', '.')
            ),
            sprintf(
                '%d dari %d CPL memenuhi target prodi (≥ %s%% mahasiswa skor ≥ %s); persentase tercapai %s–%s%%.',
                $cplMemenuhiTarget,
                count($capai),
                number_format($target, 0, ',', '.'),
                number_format($ambang, 0, ',', '.'),
                number_format($minPctCpl, 1, ',', '.'),
                number_format($maxPctCpl, 1, ',', '.')
            ),
            sprintf(
                'Rata-rata ranah CPL tertinggi di kelas %s (%s) dan terendah di kelas %s (%s). Mahasiswa kelas P (putri) masuk klaster Unggul sebesar %s%%; karena kelas berimpit dengan jenis kelamin dan dosen pengampu, perbedaan ini tidak dapat diatribusikan pada gender semata.',
                $kelasTop['Kelas'],
                number_format($kelasTop['Avg'], 1, ',', '.'),
                $kelasBot['Kelas'],
                number_format($kelasBot['Avg'], 1, ',', '.'),
                number_format($pctPutriUnggul, 1, ',', '.')
            ),
            sprintf(
                'Kehadiran berkorelasi kuat dengan rata-rata CPL (r = %s); centroid kehadiran klaster %s hanya %s%%.',
                number_format($korHadirCpl, 2, ',', '.'),
                $lastCent['Klaster'],
                number_format((float) $lastCent['Kehadiran'], 1, ',', '.')
            ),
            sprintf(
                'Prioritas perbaikan relatif tertinggi: %s. Keteraturan jadwal MK pendukungnya rata-rata %s%% (banyak pertemuan dicatat pada tanggal yang sama).',
                $top3Names,
                number_format($avgKeteraturanTop3, 1, ',', '.')
            ),
            sprintf('%d mahasiswa berada di zona transisi (u_max ≤ 0,5) dan perlu deteksi dini oleh dosen wali.', $zonaTransisi),
        ];

        $narasi = $narasiAuto;
        if (($settings['narasi_mode'] ?? 'auto') === 'custom' && trim((string) ($settings['narasi_custom'] ?? '')) !== '') {
            $lines = preg_split('/\r\n|\r|\n/', trim((string) $settings['narasi_custom']));
            $lines = array_values(array_filter(array_map('trim', $lines), fn ($l) => $l !== ''));
            if (!empty($lines)) {
                $narasi = $lines;
            }
        }

        return [
            'n_awal' => count($data['raw']['Mahasiswa'] ?? []),
            'n_akhir' => $nAkhir,
            'unggul_tercapai' => $unggulTercapai,
            'cukup_belum' => $cukupBelum,
            'pct_unggul_tercapai' => $nAkhir > 0 ? round(100 * $unggulTercapai / $nAkhir, 1) : 0,
            'pct_cukup_belum' => $nAkhir > 0 ? round(100 * $cukupBelum / $nAkhir, 1) : 0,
            'top_cpl' => $capai[0]['CPL'] ?? 'CPL10',
            'zona_transisi' => $zonaTransisi,
            'kor_hadir_cpl' => round($korHadirCpl, 3),
            'narasi' => $narasi,
            'narasi_auto' => $narasiAuto,
        ];
    }

    /**
     * Mengimpor file Excel Hasil_Analisis_FCM_CPL_PAI.xlsx yang baru ke dalam fcm_data.json.
     */
    public function importHasilExcel(string $xlsxPath, array $currentData): array
    {
        $spreadsheet = IOFactory::load($xlsxPath);
        $sheetNames = $spreadsheet->getSheetNames();
        $required = ['Ukuran_Klaster', 'Centroid', 'Ketercapaian_CPL', 'Hasil_Mahasiswa', 'Rek_Klaster', 'Rek_CPL'];
        foreach ($required as $req) {
            if (!in_array($req, $sheetNames, true)) {
                throw new \InvalidArgumentException("Sheet wajib '$req' tidak ditemukan di file Excel.");
            }
        }

        $parsed = [];
        foreach ($sheetNames as $name) {
            $rows = $spreadsheet->getSheetByName($name)->toArray(null, true, true, false);
            if (count($rows) < 2) {
                $parsed[$name] = [];
                continue;
            }
            $headers = array_map(fn ($h, $idx) => $h !== null && trim((string) $h) !== '' ? trim((string) $h) : "col_$idx", $rows[0], array_keys($rows[0]));
            $items = [];
            for ($i = 1; $i < count($rows); $i++) {
                $r = $rows[$i];
                $nonEmpty = array_filter($r, fn ($v) => $v !== null && $v !== '');
                if (empty($nonEmpty)) {
                    continue;
                }
                $assoc = [];
                foreach ($headers as $cIdx => $col) {
                    $val = $r[$cIdx] ?? null;
                    if (is_float($val)) {
                        $val = round($val, 4);
                    }
                    $assoc[$col] = $val;
                }
                $items[] = $assoc;
            }
            $parsed[$name] = $items;
        }

        // Gabungkan kolom Rekomendasi ke Hasil_Mahasiswa jika sheet Rek_Mahasiswa tersedia
        $rekMap = [];
        foreach ($parsed['Rek_Mahasiswa'] ?? [] as $rm) {
            $rekMap[$rm['ID'] ?? ''] = $rm['Rekomendasi'] ?? '';
        }
        foreach ($parsed['Hasil_Mahasiswa'] as &$m) {
            if (!isset($m['Rekomendasi'])) {
                $m['Rekomendasi'] = $rekMap[$m['ID'] ?? ''] ?? '';
            }
        }
        unset($m);

        $currentData['hasil'] = array_merge($currentData['hasil'] ?? [], $parsed);

        return $currentData;
    }
}
