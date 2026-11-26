<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Pengelola AI-PPD CPL PAI - LPM UII Dalwa</title>
    <link rel="shortcut icon" href="{{ asset('home') }}/assets/img/favicon.png" type="image/x-icon" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@2.47.0/tabler-icons.min.css">
    <style>
        body { background: #f5f5f9; font-family: 'Inter', system-ui, -apple-system, sans-serif; color: #384551; }
        .top-bar { background: #fff; border-bottom: 1px solid #e6e8ef; }
        .card { border: 0; box-shadow: 0 2px 6px rgba(67, 89, 113, .12); border-radius: .6rem; }
        .bg-label-success { background: #e8fadf; color: #28c76f; }
        .bg-label-danger { background: #ffe5e5; color: #ea5455; }
        .bg-label-primary { background: #e7e7ff; color: #696cff; }
        .bg-label-warning { background: #fff2d6; color: #ff9f43; }
    </style>
</head>
<body>

@php
    $activeTab = request('tab', 'pengaturan');
    $settings = $data['settings'];
    $cplVars = \App\Services\AiPpdService::CPL_VARS;
@endphp

<header class="top-bar py-3 mb-4">
    <div class="container-xxl d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div class="d-flex align-items-center gap-2">
            <img src="{{ asset('home') }}/assets/img/favicon.png" alt="LPM UII Dalwa" width="32" height="32" class="rounded">
            <div>
                <h5 class="fw-bold mb-0">Dashboard Pengelola AI-PPD CPL PAI</h5>
                <div class="text-muted small">Perubahan di sini langsung memengaruhi data, grafik, parameter, dan rekomendasi di <code>/ai-ppd</code></div>
            </div>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('ai-ppd.index') }}" target="_blank" class="btn btn-primary btn-sm">
                <i class="ti ti-external-link me-1"></i> Lihat Halaman Publik (/ai-ppd)
            </a>
            <a href="{{ route('root.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="ti ti-home me-1"></i> Beranda LPM
            </a>
            @if ($hasBackup)
                <form method="POST" action="{{ route('admin.ai-ppd.reset') }}" class="d-inline" onsubmit="return confirm('Kembalikan seluruh data dan pengaturan ke snapshot awal?');">
                    @csrf
                    <button type="submit" class="btn btn-outline-warning btn-sm">
                        <i class="ti ti-rotate me-1"></i> Reset ke Data Awal
                    </button>
                </form>
            @endif
        </div>
    </div>
</header>

<main class="container-xxl pb-5">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Ringkasan Live -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-muted small">Status Publikasi</div>
                    <div class="fs-5 fw-bold mt-1">
                        @if (!empty($settings['is_published']))
                            <span class="badge bg-label-success">Aktif (Publik)</span>
                        @else
                            <span class="badge bg-label-danger">Nonaktif</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-muted small">Mahasiswa Aktif</div>
                    <div class="fs-4 fw-bold text-primary">{{ $summary['n_akhir'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-muted small">Unggul + Tercapai</div>
                    <div class="fs-4 fw-bold text-success">{{ number_format($summary['pct_unggul_tercapai'], 1, ',', '.') }}%</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-muted small">Ambang / Target Prodi</div>
                    <div class="fs-4 fw-bold">{{ $settings['ambang_tercapai'] }} / {{ $settings['target_prodi'] }}%</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Nav Tabs -->
    <ul class="nav nav-tabs mb-4" role="tablist">
        <li class="nav-item">
            <button class="nav-link {{ $activeTab === 'pengaturan' ? 'active' : '' }}" data-bs-toggle="tab" data-bs-target="#be-pengaturan" type="button">
                <i class="ti ti-settings me-1"></i> Pengaturan & Ambang
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link {{ $activeTab === 'rekomendasi' ? 'active' : '' }}" data-bs-toggle="tab" data-bs-target="#be-rekomendasi" type="button">
                <i class="ti ti-bulb me-1"></i> Rekomendasi Klaster & CPL
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link {{ $activeTab === 'mahasiswa' ? 'active' : '' }}" data-bs-toggle="tab" data-bs-target="#be-mahasiswa" type="button">
                <i class="ti ti-users me-1"></i> Data Mahasiswa ({{ $summary['n_akhir'] }})
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link {{ $activeTab === 'upload' ? 'active' : '' }}" data-bs-toggle="tab" data-bs-target="#be-upload" type="button">
                <i class="ti ti-upload me-1"></i> Upload Excel & Grafik
            </button>
        </li>
    </ul>

    <div class="tab-content p-0">
        <!-- TAB 1: PENGATURAN & AMBANG -->
        <div class="tab-pane fade {{ $activeTab === 'pengaturan' ? 'show active' : '' }}" id="be-pengaturan">
            <div class="card">
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.ai-ppd.settings') }}">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-4">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="is_published" value="1" id="swPub" {{ !empty($settings['is_published']) ? 'checked' : '' }}>
                                    <label class="form-check-label fw-semibold" for="swPub">Tampilkan Halaman /ai-ppd ke Publik</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="show_mahasiswa" value="1" id="swMhs" {{ !empty($settings['show_mahasiswa']) ? 'checked' : '' }}>
                                    <label class="form-check-label fw-semibold" for="swMhs">Tampilkan Tab Data Mahasiswa</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="show_galeri" value="1" id="swGal" {{ !empty($settings['show_galeri']) ? 'checked' : '' }}>
                                    <label class="form-check-label fw-semibold" for="swGal">Tampilkan Tab Galeri & Unduhan</label>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Judul Halaman (Heading)</label>
                                <input type="text" name="heading" class="form-control" value="{{ old('heading', $settings['heading']) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Subjudul / Angkatan</label>
                                <input type="text" name="subjudul" class="form-control" value="{{ old('subjudul', $settings['subjudul']) }}" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Deskripsi / Judul Penelitian</label>
                                <textarea name="judul" class="form-control" rows="2" required>{{ old('judul', $settings['judul']) }}</textarea>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Ambang Tercapai (Skor ≥)</label>
                                <input type="number" step="0.5" name="ambang_tercapai" class="form-control" value="{{ old('ambang_tercapai', $settings['ambang_tercapai']) }}" required>
                                <small class="text-muted">Mengubah % tercapai CPL, gap target, dan garis ambang grafik.</small>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Batas Bawah Cukup (Skor ≥)</label>
                                <input type="number" step="0.5" name="ambang_cukup" class="form-control" value="{{ old('ambang_cukup', $settings['ambang_cukup']) }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Target Prodi (%)</label>
                                <input type="number" step="1" name="target_prodi" class="form-control" value="{{ old('target_prodi', $settings['target_prodi']) }}" required>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Mode Narasi Interpretasi</label>
                                <select name="narasi_mode" class="form-select">
                                    <option value="auto" {{ ($settings['narasi_mode'] ?? 'auto') === 'auto' ? 'selected' : '' }}>Otomatis Dihitung dari Data</option>
                                    <option value="custom" {{ ($settings['narasi_mode'] ?? '') === 'custom' ? 'selected' : '' }}>Gunakan Narasi Kustom di Bawah</option>
                                </select>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label fw-semibold">Narasi Kustom (Opsional, 1 baris = 1 poin)</label>
                                <textarea name="narasi_custom" class="form-control" rows="5" placeholder="Kosongkan bila menggunakan mode otomatis...">{{ old('narasi_custom', $settings['narasi_custom'] ?: implode("\n", $summary['narasi_auto'])) }}</textarea>
                            </div>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="ti ti-device-floppy me-1"></i> Simpan Pengaturan & Terapkan ke /ai-ppd
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- TAB 2: REKOMENDASI KLASTER & CPL -->
        <div class="tab-pane fade {{ $activeTab === 'rekomendasi' ? 'show active' : '' }}" id="be-rekomendasi">
            <div class="card">
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.ai-ppd.recommendations') }}">
                        @csrf
                        <h5 class="fw-bold mb-3">Rekomendasi Tindak Lanjut per Klaster</h5>
                        <div class="row g-3 mb-4">
                            @foreach ($data['hasil']['Rek_Klaster'] as $rk)
                                <div class="col-12">
                                    <label class="form-label fw-semibold">{{ $rk['Klaster'] }} ({{ $rk['n'] }} mahasiswa — {{ $rk['Karakteristik'] }})</label>
                                    <textarea name="rek_klaster[{{ $rk['Klaster'] }}]" class="form-control" rows="2" required>{{ $rk['Rekomendasi'] }}</textarea>
                                </div>
                            @endforeach
                        </div>

                        <h5 class="fw-bold mb-3">Tindakan Perbaikan untuk CPL Prioritas</h5>
                        <div class="row g-3 mb-4">
                            @foreach ($data['hasil']['Rek_CPL'] as $rc)
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">#{{ $rc['Ranking'] }} — {{ $rc['CPL'] }} ({{ $rc['Pct_Tercapai'] }}% tercapai, Prioritas: {{ $rc['Kategori_Prioritas'] }})</label>
                                    <textarea name="rek_cpl[{{ $rc['CPL'] }}]" class="form-control" rows="2" required>{{ $rc['Tindakan'] }}</textarea>
                                </div>
                            @endforeach
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="ti ti-device-floppy me-1"></i> Simpan Rekomendasi
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- TAB 3: DATA MAHASISWA -->
        <div class="tab-pane fade {{ $activeTab === 'mahasiswa' ? 'show active' : '' }}" id="be-mahasiswa">
            <div class="card">
                <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
                    <input type="text" id="beSearchMhs" class="form-control form-control-sm" style="width: 240px;" placeholder="Cari ID / Kelas / Status...">
                    <button type="button" class="btn btn-sm btn-primary" id="btnAddStudent">
                        <i class="ti ti-plus me-1"></i> Tambah Mahasiswa
                    </button>
                </div>
                <div class="table-responsive" style="max-height: 540px; overflow-y: auto;">
                    <table class="table table-sm table-hover align-middle mb-0" id="beMhsTable">
                        <thead class="table-light sticky-top">
                            <tr>
                                <th>ID</th>
                                <th>Kelas</th>
                                <th>JK</th>
                                <th class="text-end">Rata CPL</th>
                                <th class="text-end">Kehadiran</th>
                                <th class="text-end">IPK Smt</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data['hasil']['Hasil_Mahasiswa'] as $m)
                                <tr data-search="{{ strtoupper($m['ID'] . ' ' . $m['Kelas'] . ' ' . $m['Status']) }}">
                                    <td class="fw-semibold">{{ $m['ID'] }}</td>
                                    <td>{{ $m['Kelas'] }}</td>
                                    <td>{{ $m['JK'] }}</td>
                                    <td class="text-end">{{ $m['Rata_CPL'] }}</td>
                                    <td class="text-end">{{ $m['Kehadiran'] }}%</td>
                                    <td class="text-end">{{ $m['IPK_Sementara'] }}</td>
                                    <td>
                                        <span class="badge {{ $m['Status'] === 'Unggul' ? 'bg-label-primary' : ($m['Status'] === 'Tercapai' ? 'bg-label-success' : 'bg-label-warning') }}">
                                            {{ $m['Status'] }}
                                        </span>
                                    </td>
                                    <td class="text-end text-nowrap">
                                        <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2 btn-edit-student" data-student='@json($m)'>Edit</button>
                                        <form method="POST" action="{{ route('admin.ai-ppd.student.delete') }}" class="d-inline" onsubmit="return confirm('Hapus mahasiswa {{ $m['ID'] }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" name="ID" value="{{ $m['ID'] }}">
                                            <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- TAB 4: UPLOAD EXCEL & GRAFIK -->
        <div class="tab-pane fade {{ $activeTab === 'upload' ? 'show active' : '' }}" id="be-upload">
            <div class="card">
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.ai-ppd.upload') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">1. Upload Hasil_Analisis_FCM_CPL_PAI.xlsx Baru (dari R)</label>
                                <input type="file" name="hasil_excel" class="form-control" accept=".xlsx">
                                <small class="text-muted">Otomatis mem-parsing ulang seluruh sheet Excel ke data web & memperbarui file unduhan.</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">2. Upload 01_dataset_riil.xlsx (File Unduhan)</label>
                                <input type="file" name="raw_excel" class="form-control" accept=".xlsx">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">3. Upload 02_dataset_bersih.csv (File Unduhan)</label>
                                <input type="file" name="clean_csv" class="form-control" accept=".csv,.txt">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">4. Ganti Gambar Grafik Galeri (PNG)</label>
                                <div class="input-group">
                                    <select name="chart_target" class="form-select" style="max-width: 240px;">
                                        <option value="G1_indeks_validitas.png">G1_indeks_validitas.png</option>
                                        <option value="G2_pca_klaster.png">G2_pca_klaster.png</option>
                                        <option value="G3_profil_centroid.png">G3_profil_centroid.png</option>
                                        <option value="G4_distribusi_keanggotaan.png">G4_distribusi_keanggotaan.png</option>
                                        <option value="G5_ketercapaian_cpl.png">G5_ketercapaian_cpl.png</option>
                                        <option value="G6_prioritas_cpl.png">G6_prioritas_cpl.png</option>
                                        <option value="G7_klaster_kelas.png">G7_klaster_kelas.png</option>
                                        <option value="G8_heatmap_ranah_kelas.png">G8_heatmap_ranah_kelas.png</option>
                                        <option value="G9_keterlaksanaan_rps.png">G9_keterlaksanaan_rps.png</option>
                                    </select>
                                    <input type="file" name="chart_file" class="form-control" accept=".png">
                                </div>
                            </div>
                        </div>
                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="ti ti-upload me-1"></i> Unggah & Perbarui Data Publik
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Modal Tambah / Edit Mahasiswa -->
<div class="modal fade" id="modalStudent" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form method="POST" action="{{ route('admin.ai-ppd.student.save') }}" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="modalStudentTitle">Edit Data Mahasiswa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">ID Mahasiswa</label>
                        <input type="text" name="ID" id="st_ID" class="form-control form-control-sm" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">Kelas</label>
                        <select name="Kelas" id="st_Kelas" class="form-select form-select-sm" required>
                            <option value="LA">LA</option>
                            <option value="LB">LB</option>
                            <option value="LC">LC</option>
                            <option value="P">P</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-semibold">JK</label>
                        <select name="JK" id="st_JK" class="form-select form-select-sm" required>
                            <option value="L">L</option>
                            <option value="P">P</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Status Klaster</label>
                        <select name="Status" id="st_Status" class="form-select form-select-sm" required>
                            <option value="Unggul">Unggul</option>
                            <option value="Tercapai">Tercapai</option>
                            <option value="Cukup">Cukup</option>
                            <option value="Belum Tercapai">Belum Tercapai</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">Kehadiran (%)</label>
                        <input type="number" step="0.1" min="0" max="100" name="Kehadiran" id="st_Kehadiran" class="form-control form-control-sm" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">IPK Sementara</label>
                        <input type="number" step="0.01" min="0" max="4" name="IPK_Sementara" id="st_IPK_Sementara" class="form-control form-control-sm" required>
                    </div>
                    <div class="col-12"><hr class="my-1"><div class="small fw-bold text-muted">Skor 9 CPL (0–100)</div></div>
                    @foreach ($cplVars as $c)
                        <div class="col-4 col-md-2">
                            <label class="form-label small mb-0">{{ $c }}</label>
                            <input type="number" step="0.01" min="0" max="100" name="{{ $c }}" id="st_{{ $c }}" class="form-control form-control-sm" required>
                        </div>
                    @endforeach
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Rekomendasi Personal (kosongkan agar dibuat otomatis dari skor & ambang)</label>
                        <textarea name="Rekomendasi" id="st_Rekomendasi" class="form-control form-control-sm" rows="2"></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Data Mahasiswa</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const cplVars = @json($cplVars);
    const searchEl = document.getElementById('beSearchMhs');
    if (searchEl) {
        searchEl.addEventListener('input', function () {
            const q = this.value.trim().toUpperCase();
            document.querySelectorAll('#beMhsTable tbody tr').forEach(tr => {
                tr.style.display = (!q || tr.dataset.search.includes(q)) ? '' : 'none';
            });
        });
    }

    const modalEl = document.getElementById('modalStudent');
    const modal = new bootstrap.Modal(modalEl);

    document.getElementById('btnAddStudent').addEventListener('click', function () {
        document.getElementById('modalStudentTitle').textContent = 'Tambah Data Mahasiswa';
        document.getElementById('st_ID').value = 'MHSNEW';
        document.getElementById('st_ID').readOnly = false;
        document.getElementById('st_Kelas').value = 'LA';
        document.getElementById('st_JK').value = 'L';
        document.getElementById('st_Status').value = 'Tercapai';
        document.getElementById('st_Kehadiran').value = 85;
        document.getElementById('st_IPK_Sementara').value = 3.5;
        cplVars.forEach(c => document.getElementById('st_' + c).value = 80);
        document.getElementById('st_Rekomendasi').value = '';
        modal.show();
    });

    document.querySelectorAll('.btn-edit-student').forEach(btn => {
        btn.addEventListener('click', function () {
            const s = JSON.parse(this.dataset.student);
            document.getElementById('modalStudentTitle').textContent = 'Edit Mahasiswa ' + s.ID;
            document.getElementById('st_ID').value = s.ID;
            document.getElementById('st_ID').readOnly = true;
            document.getElementById('st_Kelas').value = s.Kelas;
            document.getElementById('st_JK').value = s.JK;
            document.getElementById('st_Status').value = s.Status;
            document.getElementById('st_Kehadiran').value = s.Kehadiran;
            document.getElementById('st_IPK_Sementara').value = s.IPK_Sementara;
            cplVars.forEach(c => document.getElementById('st_' + c).value = s[c]);
            document.getElementById('st_Rekomendasi').value = s.Rekomendasi || '';
            modal.show();
        });
    });
});
</script>
</body>
</html>
