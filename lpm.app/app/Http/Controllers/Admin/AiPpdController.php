<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AiPpdService;
use Illuminate\Http\Request;

class AiPpdController extends Controller
{
    public function index(AiPpdService $service)
    {
        $raw = $service->loadData();
        [$data, $summary] = $service->prepareForDisplay($raw);
        $hasBackup = file_exists($service->backupPath());

        return view('admin.ai_ppd.index', compact('data', 'summary', 'hasBackup'));
    }

    public function updateSettings(Request $request, AiPpdService $service)
    {
        $validated = $request->validate([
            'heading' => 'required|string|max:200',
            'judul' => 'required|string|max:500',
            'subjudul' => 'required|string|max:250',
            'ambang_tercapai' => 'required|numeric|min:40|max:95',
            'ambang_cukup' => 'required|numeric|min:30|max:90',
            'target_prodi' => 'required|numeric|min:10|max:100',
            'narasi_mode' => 'required|in:auto,custom',
            'narasi_custom' => 'nullable|string|max:5000',
        ]);

        $data = $service->loadData();
        $data['settings'] = array_merge($data['settings'], [
            'heading' => $validated['heading'],
            'judul' => $validated['judul'],
            'subjudul' => $validated['subjudul'],
            'is_published' => $request->boolean('is_published'),
            'show_mahasiswa' => $request->boolean('show_mahasiswa'),
            'show_galeri' => $request->boolean('show_galeri'),
            'ambang_tercapai' => (float) $validated['ambang_tercapai'],
            'ambang_cukup' => min((float) $validated['ambang_cukup'], (float) $validated['ambang_tercapai'] - 1),
            'target_prodi' => (float) $validated['target_prodi'],
            'narasi_mode' => $validated['narasi_mode'],
            'narasi_custom' => $validated['narasi_custom'] ?? '',
        ]);

        $service->saveData($data);

        return redirect()->route('admin.ai-ppd.index')->with('success', 'Pengaturan dan parameter ambang batas berhasil disimpan. Halaman /ai-ppd langsung diperbarui.');
    }

    public function updateRecommendations(Request $request, AiPpdService $service)
    {
        $data = $service->loadData();

        $klasterInputs = $request->input('rek_klaster', []);
        foreach ($data['hasil']['Rek_Klaster'] as &$rk) {
            $key = $rk['Klaster'];
            if (isset($klasterInputs[$key])) {
                $rk['Rekomendasi'] = trim((string) $klasterInputs[$key]);
            }
        }
        unset($rk);

        $cplInputs = $request->input('rek_cpl', []);
        foreach ($data['hasil']['Rek_CPL'] as &$rc) {
            $key = $rc['CPL'];
            if (isset($cplInputs[$key])) {
                $rc['Tindakan'] = trim((string) $cplInputs[$key]);
            }
        }
        unset($rc);

        $service->saveData($data);

        return redirect()->route('admin.ai-ppd.index', ['tab' => 'rekomendasi'])
            ->with('success', 'Rekomendasi per klaster dan CPL prioritas berhasil diperbarui.');
    }

    public function saveStudent(Request $request, AiPpdService $service)
    {
        $rules = [
            'ID' => 'required|string|max:30',
            'Kelas' => 'required|string|max:15',
            'JK' => 'required|in:L,P',
            'Status' => 'required|string|max:30',
            'Kehadiran' => 'required|numeric|min:0|max:100',
            'IPK_Sementara' => 'required|numeric|min:0|max:4',
            'Rekomendasi' => 'nullable|string|max:2000',
        ];
        foreach (AiPpdService::CPL_VARS as $cpl) {
            $rules[$cpl] = 'required|numeric|min:0|max:100';
        }
        $validated = $request->validate($rules);

        $data = $service->loadData();
        $ambang = (float) ($data['settings']['ambang_tercapai'] ?? 75);
        $cukup = (float) ($data['settings']['ambang_cukup'] ?? 65);

        $mhsList = $data['hasil']['Hasil_Mahasiswa'] ?? [];
        $targetId = strtoupper(trim($validated['ID']));
        $existingIdx = null;
        foreach ($mhsList as $idx => $row) {
            if (strtoupper((string) $row['ID']) === $targetId) {
                $existingIdx = $idx;
                break;
            }
        }

        $base = $existingIdx !== null ? $mhsList[$existingIdx] : [
            'ID' => $targetId,
            'Keterlaksanaan_RPS' => 85.2,
            'Klaster' => $validated['Status'] === 'Unggul' ? 1 : ($validated['Status'] === 'Tercapai' ? 2 : 3),
            'u_K1' => $validated['Status'] === 'Unggul' ? 0.85 : 0.08,
            'u_K2' => $validated['Status'] === 'Tercapai' ? 0.84 : 0.08,
            'u_K3' => $validated['Status'] === 'Cukup' ? 0.84 : 0.07,
            'PC1' => 0.0,
            'PC2' => 0.0,
        ];

        $base['ID'] = $targetId;
        $base['Kelas'] = trim($validated['Kelas']);
        $base['JK'] = $validated['JK'];
        $base['Status'] = $validated['Status'];
        $base['Kehadiran'] = round((float) $validated['Kehadiran'], 1);
        $base['IPK_Sementara'] = round((float) $validated['IPK_Sementara'], 2);

        $sum = 0.0;
        $autoRek = [];
        foreach (AiPpdService::CPL_VARS as $cpl) {
            $val = round((float) $validated[$cpl], 2);
            $base[$cpl] = $val;
            $sum += $val;
            if ($val < $cukup) {
                $autoRek[] = sprintf('REMEDIAL %s (skor %.1f)', $cpl, $val);
            } elseif ($val < $ambang) {
                $autoRek[] = sprintf('PENGAYAAN %s (skor %.1f)', $cpl, $val);
            }
        }
        $base['Rata_CPL'] = round($sum / count(AiPpdService::CPL_VARS), 2);
        if ($base['Kehadiran'] < 75) {
            $autoRek[] = sprintf('Kehadiran %.0f%% < 75%%: pendampingan dosen wali', $base['Kehadiran']);
        }

        $uMax = max((float) ($base['u_K1'] ?? 0), (float) ($base['u_K2'] ?? 0), (float) ($base['u_K3'] ?? 0));
        $base['u_max'] = round($uMax, 3);
        $base['Kepastian'] = $uMax > 0.7 ? 'Kuat' : ($uMax > 0.5 ? 'Sedang' : 'Zona transisi');

        $rekInput = trim((string) ($validated['Rekomendasi'] ?? ''));
        $base['Rekomendasi'] = $rekInput !== ''
            ? $rekInput
            : (!empty($autoRek) ? implode(' | ', $autoRek) : 'Semua CPL tercapai: pengayaan/akselerasi');

        if ($existingIdx !== null) {
            $mhsList[$existingIdx] = $base;
        } else {
            array_unshift($mhsList, $base);
        }

        $data['hasil']['Hasil_Mahasiswa'] = $mhsList;
        $service->saveData($data);

        return redirect()->route('admin.ai-ppd.index', ['tab' => 'mahasiswa'])
            ->with('success', "Data mahasiswa {$targetId} berhasil disimpan dan metrik /ai-ppd telah diperbarui.");
    }

    public function deleteStudent(Request $request, AiPpdService $service)
    {
        $request->validate(['ID' => 'required|string']);
        $targetId = strtoupper(trim($request->input('ID')));

        $data = $service->loadData();
        $before = count($data['hasil']['Hasil_Mahasiswa'] ?? []);
        $data['hasil']['Hasil_Mahasiswa'] = array_values(array_filter(
            $data['hasil']['Hasil_Mahasiswa'] ?? [],
            fn ($row) => strtoupper((string) ($row['ID'] ?? '')) !== $targetId
        ));

        if (count($data['hasil']['Hasil_Mahasiswa']) === $before) {
            return redirect()->route('admin.ai-ppd.index', ['tab' => 'mahasiswa'])
                ->with('error', "Mahasiswa {$targetId} tidak ditemukan.");
        }

        $service->saveData($data);

        return redirect()->route('admin.ai-ppd.index', ['tab' => 'mahasiswa'])
            ->with('success', "Data mahasiswa {$targetId} berhasil dihapus dari tampilan /ai-ppd.");
    }

    public function uploadFiles(Request $request, AiPpdService $service)
    {
        $request->validate([
            'hasil_excel' => 'nullable|file|mimes:xlsx|max:10240',
            'raw_excel' => 'nullable|file|mimes:xlsx|max:10240',
            'clean_csv' => 'nullable|file|mimes:csv,txt|max:10240',
            'chart_file' => 'nullable|image|mimes:png|max:5120',
            'chart_target' => 'nullable|string',
        ]);

        $data = $service->loadData();
        $updated = [];
        $downloadDir = base_path('../public_html/ai-ppd-assets/download');
        $gambarDir = base_path('../public_html/ai-ppd-assets/gambar');
        if (!is_dir($downloadDir)) {
            mkdir($downloadDir, 0755, true);
        }
        if (!is_dir($gambarDir)) {
            mkdir($gambarDir, 0755, true);
        }

        try {
            if ($request->hasFile('hasil_excel')) {
                $file = $request->file('hasil_excel');
                $data = $service->importHasilExcel($file->getRealPath(), $data);
                $file->move($downloadDir, 'Hasil_Analisis_FCM_CPL_PAI.xlsx');
                $service->saveData($data);
                $updated[] = 'Hasil_Analisis_FCM_CPL_PAI.xlsx (seluruh tabel & grafik diperbarui)';
            }

            if ($request->hasFile('raw_excel')) {
                $request->file('raw_excel')->move($downloadDir, '01_dataset_riil.xlsx');
                $updated[] = '01_dataset_riil.xlsx';
            }

            if ($request->hasFile('clean_csv')) {
                $request->file('clean_csv')->move($downloadDir, '02_dataset_bersih.csv');
                $updated[] = '02_dataset_bersih.csv';
            }

            $allowedCharts = [
                'G1_indeks_validitas.png',
                'G2_pca_klaster.png',
                'G3_profil_centroid.png',
                'G4_distribusi_keanggotaan.png',
                'G5_ketercapaian_cpl.png',
                'G6_prioritas_cpl.png',
                'G7_klaster_kelas.png',
                'G8_heatmap_ranah_kelas.png',
                'G9_keterlaksanaan_rps.png',
            ];
            if ($request->hasFile('chart_file') && in_array($request->input('chart_target'), $allowedCharts, true)) {
                $target = $request->input('chart_target');
                $request->file('chart_file')->move($gambarDir, $target);
                $updated[] = "Grafik {$target}";
            }
        } catch (\Throwable $e) {
            return redirect()->route('admin.ai-ppd.index', ['tab' => 'upload'])
                ->with('error', 'Gagal memproses file unggahan: ' . $e->getMessage());
        }

        if (empty($updated)) {
            return redirect()->route('admin.ai-ppd.index', ['tab' => 'upload'])
                ->with('error', 'Pilih minimal satu file untuk diunggah.');
        }

        return redirect()->route('admin.ai-ppd.index', ['tab' => 'upload'])
            ->with('success', 'Berhasil memperbarui: ' . implode(', ', $updated));
    }

    public function resetData(AiPpdService $service)
    {
        if (!$service->resetToBackup()) {
            return redirect()->route('admin.ai-ppd.index')->with('error', 'Belum ada perubahan yang perlu di-reset (data masih asli).');
        }

        return redirect()->route('admin.ai-ppd.index')->with('success', 'Seluruh data & pengaturan AI-PPD dikembalikan ke snapshot awal.');
    }
}
