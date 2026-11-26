@extends('layouts.home.template')
@section('title', ($settings['heading'] ?? 'Asesmen Cerdas CPL Prodi PAI') . ' - LPM UII Dalwa')
@section('content')

<div style="height: 50px"></div>
<div class="page-content mt-100" style="margin-bottom: 90px">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-11">

                @if (empty($settings['is_published']) && !empty($isAdminPreview))
                    <div class="alert alert-warning d-flex justify-content-between align-items-center mb-4">
                        <span><strong>Mode Pratinjau Admin:</strong> Halaman ini saat ini berstatus <em>Nonaktif</em> bagi publik.</span>
                        <a href="{{ route('admin.ai-ppd.index') }}" class="btn btn-sm btn-dark">Kelola di Backend</a>
                    </div>
                @endif

                <!-- Header -->
                <div class="text-center mb-4" data-aos="fade-up">
                    <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill mb-2 fw-semibold">
                        AI untuk Penambangan Data Pendidikan · Project 4 (Fuzzy C-Means)
                    </span>
                    <h1 class="heading text-36 fw-bold mb-2">{{ $settings['heading'] }}</h1>
                    <p class="text text-16 text-muted mb-0 mx-auto" style="max-width: 820px;">
                        {{ $settings['judul'] }} · {{ $settings['subjudul'] }}
                    </p>
                </div>

                <!-- KPI Cards -->
                <div class="row g-3 mb-4" data-aos="fade-up">
                    <div class="col-6 col-md-3">
                        <div class="card border-0 shadow-sm radius18 h-100">
                            <div class="card-body p-3 text-center">
                                <div class="text-muted small">Mahasiswa Dianalisis</div>
                                <div class="fs-2 fw-bold text-primary">{{ $summary['n_akhir'] }}</div>
                                <div class="small text-muted">Dari {{ $summary['n_awal'] }} data awal</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="card border-0 shadow-sm radius18 h-100">
                            <div class="card-body p-3 text-center">
                                <div class="text-muted small">Unggul + Tercapai</div>
                                <div class="fs-2 fw-bold text-success">{{ number_format($summary['pct_unggul_tercapai'], 1, ',', '.') }}%</div>
                                <div class="small text-muted">{{ $summary['unggul_tercapai'] }} mhs kompeten (≥ {{ $settings['ambang_tercapai'] }})</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="card border-0 shadow-sm radius18 h-100">
                            <div class="card-body p-3 text-center">
                                <div class="text-muted small">Klaster Cukup / Belum</div>
                                <div class="fs-2 fw-bold text-danger">{{ number_format($summary['pct_cukup_belum'], 1, ',', '.') }}%</div>
                                <div class="small text-muted">{{ $summary['cukup_belum'] }} mhs · Zona transisi: {{ $summary['zona_transisi'] }} mhs</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="card border-0 shadow-sm radius18 h-100">
                            <div class="card-body p-3 text-center">
                                <div class="text-muted small">Prioritas Perbaikan #1</div>
                                <div class="fs-2 fw-bold text-warning">{{ $summary['top_cpl'] }}</div>
                                <div class="small text-muted">r(Hadir, CPL) = {{ number_format($summary['kor_hadir_cpl'], 2, ',', '.') }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Nav Tabs -->
                <ul class="nav nav-pills justify-content-center gap-2 mb-4" id="aiPpdTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active fw-semibold" data-bs-toggle="pill" data-bs-target="#tab-ringkasan" type="button">
                            Ringkasan & Grafik
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-semibold" data-bs-toggle="pill" data-bs-target="#tab-analisis" type="button">
                            Klaster, CPL & Evaluasi
                        </button>
                    </li>
                    @if (!empty($settings['show_mahasiswa']))
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-semibold" data-bs-toggle="pill" data-bs-target="#tab-mahasiswa" type="button">
                            Data Mahasiswa & Asesmen Personal
                        </button>
                    </li>
                    @endif
                    @if (!empty($settings['show_galeri']))
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-semibold" data-bs-toggle="pill" data-bs-target="#tab-unduh" type="button">
                            Galeri Grafik R & Unduhan
                        </button>
                    </li>
                    @endif
                </ul>

                <div class="tab-content">
                    <!-- TAB 1: Ringkasan & Grafik -->
                    <div class="tab-pane fade show active" id="tab-ringkasan">
                        <div class="row g-4 mb-4">
                            <div class="col-lg-5">
                                <div class="card border-0 shadow-sm radius18 h-100">
                                    <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                                        <h5 class="fw-bold mb-0">Komposisi Klaster Mahasiswa</h5>
                                    </div>
                                    <div class="card-body p-3">
                                        <div id="chart_komp" style="height: 300px;"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-7">
                                <div class="card border-0 shadow-sm radius18 h-100">
                                    <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                                        <h5 class="fw-bold mb-0">Profil Centroid 9 CPL per Klaster</h5>
                                    </div>
                                    <div class="card-body p-3">
                                        <div id="chart_cent" style="height: 300px;"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="card border-0 shadow-sm radius18 h-100">
                                    <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                                        <h5 class="fw-bold mb-0">% Mahasiswa Tercapai per CPL (Target {{ $settings['target_prodi'] }}%)</h5>
                                    </div>
                                    <div class="card-body p-3">
                                        <div id="chart_capai" style="height: 320px;"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="card border-0 shadow-sm radius18 h-100">
                                    <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                                        <h5 class="fw-bold mb-0">Ranking Prioritas Perbaikan CPL</h5>
                                    </div>
                                    <div class="card-body p-3">
                                        <div id="chart_prior" style="height: 320px;"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card border-0 shadow-sm radius18 mb-4">
                            <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                                <h5 class="fw-bold mb-0">Interpretasi Utama Hasil Model FCM</h5>
                            </div>
                            <div class="card-body p-4">
                                <ol class="mb-0" style="line-height: 1.7;">
                                    @foreach ($summary['narasi'] as $n)
                                        <li class="mb-2">{{ $n }}</li>
                                    @endforeach
                                </ol>
                            </div>
                        </div>

                        <div class="row g-4">
                            <div class="col-lg-6">
                                <div class="card border-0 shadow-sm radius18 h-100">
                                    <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                                        <h5 class="fw-bold mb-0">Rekomendasi Pembelajaran per Klaster</h5>
                                    </div>
                                    <div class="card-body p-4">
                                        <div class="table-responsive">
                                            <table class="table table-hover align-middle mb-0">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>Klaster</th>
                                                        <th class="text-center">n</th>
                                                        <th>Rekomendasi Tindak Lanjut</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($data['hasil']['Rek_Klaster'] as $rk)
                                                        <tr>
                                                            <td>
                                                                <div class="fw-bold">{{ $rk['Klaster'] }}</div>
                                                                <div class="text-muted" style="font-size: 12px;">{{ $rk['Karakteristik'] }}</div>
                                                            </td>
                                                            <td class="text-center">{{ $rk['n'] }}</td>
                                                            <td class="small">{{ $rk['Rekomendasi'] }}</td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="card border-0 shadow-sm radius18 h-100">
                                    <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                                        <h5 class="fw-bold mb-0">Rekomendasi CPL Prioritas</h5>
                                    </div>
                                    <div class="card-body p-4">
                                        <div class="table-responsive">
                                            <table class="table table-hover align-middle mb-0">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>Rank</th>
                                                        <th>CPL</th>
                                                        <th>Prioritas</th>
                                                        <th>Tindakan Perbaikan</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($data['hasil']['Rek_CPL'] as $rc)
                                                        <tr>
                                                            <td>#{{ $rc['Ranking'] }}</td>
                                                            <td class="fw-bold">{{ $rc['CPL'] }}</td>
                                                            <td>
                                                                <span class="badge {{ $rc['Kategori_Prioritas'] === 'Tinggi' ? 'bg-danger' : 'bg-warning text-dark' }}">
                                                                    {{ $rc['Kategori_Prioritas'] }}
                                                                </span>
                                                            </td>
                                                            <td class="small">{{ $rc['Tindakan'] }}</td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- TAB 2: Klaster, CPL & Evaluasi -->
                    <div class="tab-pane fade" id="tab-analisis">
                        <div class="row g-4">
                            <div class="col-lg-6">
                                <div class="card border-0 shadow-sm radius18 h-100">
                                    <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                                        <h5 class="fw-bold mb-0">Ukuran Klaster & Mutu</h5>
                                    </div>
                                    <div class="card-body p-4">
                                        <div class="table-responsive">
                                            <table class="table table-sm table-hover align-middle">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>Status</th>
                                                        <th class="text-end">n</th>
                                                        <th class="text-end">%</th>
                                                        <th class="text-end">Rata CPL</th>
                                                        <th class="text-end">Kehadiran</th>
                                                        <th class="text-end">IPK Smt</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($data['hasil']['Ukuran_Klaster'] as $u)
                                                        <tr>
                                                            <td class="fw-semibold">{{ $u['Status'] }}</td>
                                                            <td class="text-end">{{ $u['n'] }}</td>
                                                            <td class="text-end">{{ number_format($u['Persen'], 1, ',', '.') }}%</td>
                                                            <td class="text-end">{{ number_format($u['Rata_CPL'], 2, ',', '.') }}</td>
                                                            <td class="text-end">{{ number_format($u['Kehadiran'], 1, ',', '.') }}%</td>
                                                            <td class="text-end">{{ number_format($u['IPK_Sementara'], 2, ',', '.') }}</td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>

                                        <h6 class="fw-bold mt-4 mb-2">Tabulasi Silang per Kelas (%)</h6>
                                        <div class="table-responsive">
                                            <table class="table table-sm table-bordered mb-3">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>Kelas</th>
                                                        <th class="text-end">Unggul (%)</th>
                                                        <th class="text-end">Tercapai (%)</th>
                                                        <th class="text-end">Cukup (%)</th>
                                                        <th class="text-end">n</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($data['hasil']['Silang_Kelas'] as $sk)
                                                        <tr>
                                                            <td class="fw-semibold">{{ $sk['Kategori'] }}</td>
                                                            <td class="text-end">{{ number_format($sk['Unggul'], 1, ',', '.') }}</td>
                                                            <td class="text-end">{{ number_format($sk['Tercapai'], 1, ',', '.') }}</td>
                                                            <td class="text-end">{{ number_format($sk['Cukup'], 1, ',', '.') }}</td>
                                                            <td class="text-end">{{ $sk['n'] }}</td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>

                                        <h6 class="fw-bold mt-3 mb-2">Tabulasi Silang per Jenis Kelamin (%)</h6>
                                        <div class="table-responsive">
                                            <table class="table table-sm table-bordered mb-0">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>JK</th>
                                                        <th class="text-end">Unggul (%)</th>
                                                        <th class="text-end">Tercapai (%)</th>
                                                        <th class="text-end">Cukup (%)</th>
                                                        <th class="text-end">n</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($data['hasil']['Silang_JK'] as $sj)
                                                        <tr>
                                                            <td class="fw-semibold">{{ $sj['Kategori'] }}</td>
                                                            <td class="text-end">{{ number_format($sj['Unggul'], 1, ',', '.') }}</td>
                                                            <td class="text-end">{{ number_format($sj['Tercapai'], 1, ',', '.') }}</td>
                                                            <td class="text-end">{{ number_format($sj['Cukup'], 1, ',', '.') }}</td>
                                                            <td class="text-end">{{ $sj['n'] }}</td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="card border-0 shadow-sm radius18 h-100">
                                    <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                                        <h5 class="fw-bold mb-0">Evaluasi & Validitas Model FCM</h5>
                                    </div>
                                    <div class="card-body p-4">
                                        <div class="table-responsive mb-4">
                                            <table class="table table-sm table-hover mb-0">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>Aspek Evaluasi (c = 3, m = 2)</th>
                                                        <th class="text-end">Nilai</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($data['hasil']['Evaluasi'] as $ev)
                                                        <tr>
                                                            <td class="small">{{ $ev['Aspek'] }}</td>
                                                            <td class="text-end fw-semibold">{{ number_format($ev['Nilai'], 3, ',', '.') }}</td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>

                                        <h6 class="fw-bold mb-2">Perbandingan Indeks Validitas c = 2–6</h6>
                                        <div class="table-responsive">
                                            <table class="table table-sm table-bordered mb-0">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th class="text-center">c</th>
                                                        <th class="text-end">PC ↑</th>
                                                        <th class="text-end">PE ↓</th>
                                                        <th class="text-end">XB ↓</th>
                                                        <th class="text-end">Sil ↑</th>
                                                        <th class="text-end">FuzzySil ↑</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($data['hasil']['Validitas_c'] as $v)
                                                        <tr class="{{ $v['c'] == 3 ? 'table-primary fw-semibold' : '' }}">
                                                            <td class="text-center">{{ $v['c'] }}</td>
                                                            <td class="text-end">{{ number_format($v['PC'], 3, ',', '.') }}</td>
                                                            <td class="text-end">{{ number_format($v['PE'], 3, ',', '.') }}</td>
                                                            <td class="text-end">{{ number_format($v['XB'], 3, ',', '.') }}</td>
                                                            <td class="text-end">{{ number_format($v['Silhouette'], 3, ',', '.') }}</td>
                                                            <td class="text-end">{{ number_format($v['FuzzySil'], 3, ',', '.') }}</td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="card border-0 shadow-sm radius18">
                                    <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                                        <h5 class="fw-bold mb-0">Ketercapaian & Prioritas Perbaikan per CPL (Ambang ≥ {{ $settings['ambang_tercapai'] }})</h5>
                                    </div>
                                    <div class="card-body p-4">
                                        <div class="table-responsive">
                                            <table class="table table-sm table-hover align-middle mb-0">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>Rank</th>
                                                        <th>CPL</th>
                                                        <th>Ranah</th>
                                                        <th class="text-end">Rata Skor</th>
                                                        <th class="text-end">% Tercapai</th>
                                                        <th class="text-end">Gap Target</th>
                                                        <th class="text-end">Keteraturan MK</th>
                                                        <th class="text-end">Indeks Prioritas</th>
                                                        <th>Prioritas</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($data['hasil']['Ketercapaian_CPL'] as $cp)
                                                        <tr>
                                                            <td>#{{ $cp['Ranking'] }}</td>
                                                            <td class="fw-bold">{{ $cp['CPL'] }}</td>
                                                            <td>{{ $cp['Ranah'] }}</td>
                                                            <td class="text-end">{{ number_format($cp['Rata'], 2, ',', '.') }}</td>
                                                            <td class="text-end">{{ number_format($cp['Pct_Tercapai'], 1, ',', '.') }}%</td>
                                                            <td class="text-end {{ $cp['Gap'] >= 0 ? 'text-success' : 'text-danger' }}">
                                                                {{ $cp['Gap'] >= 0 ? '+' : '' }}{{ number_format($cp['Gap'], 1, ',', '.') }}%
                                                            </td>
                                                            <td class="text-end">{{ number_format($cp['Keteraturan_MK'], 1, ',', '.') }}%</td>
                                                            <td class="text-end fw-semibold">{{ number_format($cp['Indeks_Prioritas'], 3, ',', '.') }}</td>
                                                            <td>
                                                                <span class="badge {{ $cp['Kategori_Prioritas'] === 'Tinggi' ? 'bg-danger' : ($cp['Kategori_Prioritas'] === 'Sedang' ? 'bg-warning text-dark' : 'bg-secondary') }}">
                                                                    {{ $cp['Kategori_Prioritas'] }}
                                                                </span>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if (!empty($settings['show_mahasiswa']))
                    <!-- TAB 3: Data Mahasiswa & Asesmen Personal -->
                    <div class="tab-pane fade" id="tab-mahasiswa">
                        <div class="row g-4">
                            <div class="col-lg-7">
                                <div class="card border-0 shadow-sm radius18">
                                    <div class="card-header bg-white border-0 pt-4 px-4 pb-2">
                                        <div class="row g-2 align-items-center">
                                            <div class="col-md-4">
                                                <input type="text" id="mhsSearch" class="form-control form-control-sm" placeholder="Cari ID (mis. MHS001)...">
                                            </div>
                                            <div class="col-md-4">
                                                <select id="mhsFilterKelas" class="form-select form-select-sm">
                                                    <option value="">Semua Kelas</option>
                                                    <option value="LA">LA</option>
                                                    <option value="LB">LB</option>
                                                    <option value="LC">LC</option>
                                                    <option value="P">P</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <select id="mhsFilterStatus" class="form-select form-select-sm">
                                                    <option value="">Semua Status</option>
                                                    <option value="Unggul">Unggul</option>
                                                    <option value="Tercapai">Tercapai</option>
                                                    <option value="Cukup">Cukup</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body p-3">
                                        <div class="table-responsive" style="max-height: 520px; overflow-y: auto;">
                                            <table class="table table-sm table-hover align-middle" id="mhsTable">
                                                <thead class="table-light sticky-top">
                                                    <tr>
                                                        <th>ID</th>
                                                        <th>Kelas</th>
                                                        <th class="text-end">Rata CPL</th>
                                                        <th class="text-end">Hadir</th>
                                                        <th>Status</th>
                                                        <th class="text-end">u_max</th>
                                                        <th>Aksi</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($data['hasil']['Hasil_Mahasiswa'] as $m)
                                                        @php
                                                            $stCol = $m['Status'] === 'Unggul' ? '#1757ac' : ($m['Status'] === 'Tercapai' ? '#0aac23' : ($m['Status'] === 'Cukup' ? '#f2a600' : '#dc3c3d'));
                                                        @endphp
                                                        <tr>
                                                            <td class="fw-semibold">{{ $m['ID'] }}</td>
                                                            <td>{{ $m['Kelas'] }}</td>
                                                            <td class="text-end">{{ $m['Rata_CPL'] }}</td>
                                                            <td class="text-end">{{ $m['Kehadiran'] }}%</td>
                                                            <td><span class="badge" style="background:{{ $stCol }}">{{ $m['Status'] }}</span></td>
                                                            <td class="text-end">{{ $m['u_max'] }}</td>
                                                            <td><button type="button" class="btn btn-xs btn-outline-primary py-0 px-2 pick-mhs" data-id="{{ $m['ID'] }}">Detail</button></td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-5">
                                <div class="card border-0 shadow-sm radius18 h-100">
                                    <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                                        <h5 class="fw-bold mb-0">Profil & Rekomendasi Personal</h5>
                                    </div>
                                    <div class="card-body p-4">
                                        @php
                                            $firstMhs = $data['hasil']['Hasil_Mahasiswa'][0] ?? null;
                                            $firstCol = $firstMhs ? ($firstMhs['Status'] === 'Unggul' ? '#1757ac' : ($firstMhs['Status'] === 'Tercapai' ? '#0aac23' : ($firstMhs['Status'] === 'Cukup' ? '#f2a600' : '#dc3c3d'))) : '#333';
                                            $firstRecs = $firstMhs ? array_filter(explode(' | ', (string) ($firstMhs['Rekomendasi'] ?? ''))) : [];
                                        @endphp
                                        <div id="detailMeta" class="mb-3">
                                            @if ($firstMhs)
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <h5 class="fw-bold mb-0">{{ $firstMhs['ID'] }} <span class="text-muted fw-normal">({{ $firstMhs['Kelas'] }} / {{ $firstMhs['JK'] }})</span></h5>
                                                        <div class="small text-muted">IPK Smt: {{ $firstMhs['IPK_Sementara'] }} · Hadir: {{ $firstMhs['Kehadiran'] }}% · u_max: {{ $firstMhs['u_max'] }} ({{ $firstMhs['Kepastian'] }})</div>
                                                    </div>
                                                    <span class="badge px-3 py-2" style="background:{{ $firstCol }}">{{ $firstMhs['Status'] }}</span>
                                                </div>
                                            @endif
                                        </div>
                                        <div id="chart_ind" style="height: 240px;"></div>
                                        <div class="mt-3">
                                            <h6 class="fw-bold">Rekomendasi Pembelajaran:</h6>
                                            <ul id="detailRek" class="small ps-3 mb-0">
                                                @foreach ($firstRecs as $rec)
                                                    <li class="mb-1">{{ $rec }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    @if (!empty($settings['show_galeri']))
                    <!-- TAB 4: Galeri & Unduhan -->
                    <div class="tab-pane fade" id="tab-unduh">
                        <div class="card border-0 shadow-sm radius18 mb-4">
                            <div class="card-body p-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
                                <div>
                                    <h5 class="fw-bold mb-1">Unduh Data & Tabel Hasil Analisis</h5>
                                    <p class="text-muted small mb-0">Berkas sumber dan hasil analisis asli dari pipeline R.</p>
                                </div>
                                <div class="d-flex flex-wrap gap-2">
                                    <a href="{{ asset('ai-ppd-assets/download/01_dataset_riil.xlsx') }}" class="btn btn-sm btn-outline-primary">01_dataset_riil.xlsx</a>
                                    <a href="{{ asset('ai-ppd-assets/download/02_dataset_bersih.csv') }}" class="btn btn-sm btn-outline-primary">02_dataset_bersih.csv</a>
                                    <a href="{{ asset('ai-ppd-assets/download/Hasil_Analisis_FCM_CPL_PAI.xlsx') }}" class="btn btn-sm btn-success">Hasil_Analisis_FCM_CPL_PAI.xlsx</a>
                                </div>
                            </div>
                        </div>
                        <div class="row g-3">
                            @php
                                $galeri = [
                                    ['G1_indeks_validitas.png', 'G1. Indeks Validitas c = 2–6'],
                                    ['G2_pca_klaster.png', 'G2. Sebaran Mahasiswa (PCA)'],
                                    ['G3_profil_centroid.png', 'G3. Profil Centroid 9 CPL'],
                                    ['G4_distribusi_keanggotaan.png', 'G4. Distribusi Derajat Keanggotaan u_max'],
                                    ['G5_ketercapaian_cpl.png', 'G5. Ketercapaian per CPL'],
                                    ['G6_prioritas_cpl.png', 'G6. Ranking Prioritas Perbaikan CPL'],
                                    ['G7_klaster_kelas.png', 'G7. Komposisi Klaster per Kelas'],
                                    ['G8_heatmap_ranah_kelas.png', 'G8. Heatmap Ranah CPL × Kelas'],
                                    ['G9_keterlaksanaan_rps.png', 'G9. Keterlaksanaan RPS MK × Kelas'],
                                ];
                            @endphp
                            @foreach ($galeri as $g)
                                <div class="col-md-4">
                                    <div class="card border-0 shadow-sm radius18 h-100">
                                        <img src="{{ asset('ai-ppd-assets/gambar/' . $g[0]) }}" class="card-img-top p-2 rounded" alt="{{ $g[1] }}">
                                        <div class="card-body py-2 px-3">
                                            <div class="small fw-semibold">{{ $g[1] }}</div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>

            </div>
        </div>
    </div>
</div>

@push('script')
<script src="https://cdn.plot.ly/plotly-2.35.2.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', async function () {
    let FCM = @json($data['hasil']);
    let AMBANG = {{ (float) $settings['ambang_tercapai'] }};
    let CUKUP = {{ (float) $settings['ambang_cukup'] }};
    let TARGET = {{ (float) $settings['target_prodi'] }};

    // Sinkronisasi langsung dari endpoint backend /ai-ppd/data sebagai satu sumber data
    try {
        const res = await fetch("{{ route('ai-ppd.data') }}", { headers: { 'Accept': 'application/json' } });
        if (res.ok) {
            const payload = await res.json();
            if (payload && payload.hasil) {
                FCM = payload.hasil;
                AMBANG = Number(payload.settings?.ambang_tercapai ?? AMBANG);
                CUKUP = Number(payload.settings?.ambang_cukup ?? CUKUP);
                TARGET = Number(payload.settings?.target_prodi ?? TARGET);
            }
        }
    } catch (e) { /* gunakan fallback data render awal */ }
    const CPL_VARS = ['CPL1','CPL2','CPL3','CPL4','CPL5','CPL9','CPL10','CPL15','CPL16'];
    const STATUS_COLORS = { 'Unggul': '#1757ac', 'Tercapai': '#0aac23', 'Cukup': '#f2a600', 'Belum Tercapai': '#dc3c3d' };

    Plotly.newPlot('chart_komp', [{
        x: FCM.Ukuran_Klaster.map(r => r.Status),
        y: FCM.Ukuran_Klaster.map(r => r.n),
        type: 'bar',
        marker: { color: FCM.Ukuran_Klaster.map(r => STATUS_COLORS[r.Status] || '#257de0') },
        text: FCM.Ukuran_Klaster.map(r => `${r.n} (${r.Persen}%)`),
        textposition: 'outside'
    }], { margin: { t: 20, b: 40, l: 45, r: 20 }, yaxis: { title: 'Jumlah', range: [0, Math.max(...FCM.Ukuran_Klaster.map(r => r.n), 10) * 1.22] } }, { responsive: true });

    Plotly.newPlot('chart_cent', FCM.Centroid.map(c => ({
        x: CPL_VARS,
        y: CPL_VARS.map(k => c[k]),
        type: 'scatter',
        mode: 'lines+markers',
        name: c.Klaster,
        line: { color: STATUS_COLORS[c.Klaster] || '#257de0', width: 2.5 }
    })), {
        margin: { t: 20, b: 40, l: 45, r: 20 },
        yaxis: { title: 'Skor CPL', range: [60, 100] },
        legend: { orientation: 'h', y: 1.12 },
        shapes: [{ type: 'line', x0: -0.5, x1: 8.5, y0: AMBANG, y1: AMBANG, line: { dash: 'dot', color: '#555' } }]
    }, { responsive: true });

    const cpSorted = [...FCM.Ketercapaian_CPL].sort((a, b) => a.Pct_Tercapai - b.Pct_Tercapai);
    Plotly.newPlot('chart_capai', [{
        y: cpSorted.map(r => r.CPL),
        x: cpSorted.map(r => r.Pct_Tercapai),
        type: 'bar',
        orientation: 'h',
        marker: { color: cpSorted.map(r => STATUS_COLORS[r.Status_CPL] || '#0aac23') },
        text: cpSorted.map(r => `${r.Pct_Tercapai}%`),
        textposition: 'outside'
    }], {
        margin: { t: 15, b: 40, l: 55, r: 35 },
        xaxis: { title: '% Tercapai', range: [0, 110] },
        shapes: [{ type: 'line', x0: TARGET, x1: TARGET, y0: -0.5, y1: cpSorted.length - 0.5, line: { dash: 'dash', color: '#333' } }]
    }, { responsive: true });

    const cpRev = [...FCM.Ketercapaian_CPL].reverse();
    Plotly.newPlot('chart_prior', [{
        y: cpRev.map(r => r.CPL),
        x: cpRev.map(r => r.Indeks_Prioritas),
        type: 'bar',
        orientation: 'h',
        marker: { color: '#257de0' },
        text: cpRev.map(r => `#${r.Ranking}`),
        textposition: 'outside'
    }], { margin: { t: 15, b: 40, l: 55, r: 35 }, xaxis: { title: 'Indeks Prioritas (0–1)', range: [0, 1.1] } }, { responsive: true });

    const tbody = document.querySelector('#mhsTable tbody');
    if (tbody) {
        const searchEl = document.getElementById('mhsSearch');
        const kelasEl = document.getElementById('mhsFilterKelas');
        const statusEl = document.getElementById('mhsFilterStatus');

        function showDetail(m) {
            document.getElementById('detailMeta').innerHTML = `
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="fw-bold mb-0">${m.ID} <span class="text-muted fw-normal">(${m.Kelas} / ${m.JK})</span></h5>
                        <div class="small text-muted">IPK Smt: ${m.IPK_Sementara} · Hadir: ${m.Kehadiran}% · u_max: ${m.u_max} (${m.Kepastian})</div>
                    </div>
                    <span class="badge px-3 py-2" style="background:${STATUS_COLORS[m.Status] || '#333'}">${m.Status}</span>
                </div>`;
            const vals = CPL_VARS.map(k => m[k]);
            Plotly.newPlot('chart_ind', [{
                x: CPL_VARS, y: vals, type: 'bar',
                marker: { color: vals.map(v => v >= AMBANG ? '#0aac23' : (v >= CUKUP ? '#f2a600' : '#dc3c3d')) }
            }], {
                margin: { t: 15, b: 35, l: 40, r: 10 },
                yaxis: { range: [40, 100] },
                shapes: [{ type: 'line', x0: -0.5, x1: 8.5, y0: AMBANG, y1: AMBANG, line: { dash: 'dash', color: '#444' } }]
            }, { responsive: true });
            const recs = (m.Rekomendasi || '').split(' | ').filter(Boolean);
            document.getElementById('detailRek').innerHTML = recs.map(r => `<li class="mb-1">${r}</li>`).join('');
        }

        function renderRows() {
            const q = searchEl.value.trim().toUpperCase();
            const k = kelasEl.value;
            const s = statusEl.value;
            const rows = FCM.Hasil_Mahasiswa.filter(m =>
                (!q || String(m.ID).toUpperCase().includes(q)) &&
                (!k || m.Kelas === k) &&
                (!s || m.Status === s)
            );
            tbody.innerHTML = rows.map(m => `
                <tr>
                    <td class="fw-semibold">${m.ID}</td>
                    <td>${m.Kelas}</td>
                    <td class="text-end">${m.Rata_CPL}</td>
                    <td class="text-end">${m.Kehadiran}%</td>
                    <td><span class="badge" style="background:${STATUS_COLORS[m.Status] || '#333'}">${m.Status}</span></td>
                    <td class="text-end">${m.u_max}</td>
                    <td><button type="button" class="btn btn-xs btn-outline-primary py-0 px-2 pick-mhs" data-id="${m.ID}">Detail</button></td>
                </tr>`).join('');
            tbody.querySelectorAll('.pick-mhs').forEach(btn => {
                btn.addEventListener('click', () => {
                    const found = FCM.Hasil_Mahasiswa.find(x => x.ID === btn.dataset.id);
                    if (found) showDetail(found);
                });
            });
        }

        [searchEl, kelasEl, statusEl].forEach(el => el.addEventListener('input', renderRows));
        renderRows();
        if (FCM.Hasil_Mahasiswa.length) showDetail(FCM.Hasil_Mahasiswa[0]);
    }

    document.querySelectorAll('button[data-bs-toggle="pill"]').forEach(btn => {
        btn.addEventListener('shown.bs.tab', () => {
            window.dispatchEvent(new Event('resize'));
        });
    });
});
</script>
@endpush
@endsection
