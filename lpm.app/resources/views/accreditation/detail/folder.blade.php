@extends('layouts.home.template')
@section('title', $category->name . ' - ' . ($accreditation->prodi->nama ?? 'Akreditasi') . ' - LPM UII Dalwa')
@section('content')

    <style>
        .custom-detail-section {
            background: linear-gradient(180deg, #f8fafc 0%, #ffffff 100%);
            padding-bottom: 80px;
            min-height: 80vh;
        }

        .section-header-card {
            background: #ffffff;
            border: 1px solid rgba(226, 232, 240, 0.8);
            border-radius: 20px;
            padding: 32px;
            box-shadow: 0 10px 30px -10px rgba(0, 0, 0, 0.05);
            margin-bottom: 24px;
        }

        .section-badge-header {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 18px;
            background: rgba(79, 70, 229, 0.08);
            color: #4f46e5;
            border-radius: 30px;
            font-size: 0.875rem;
            font-weight: 600;
            margin-bottom: 12px;
        }

        .btn-modern-action {
            border-radius: 12px;
            padding: 10px 20px;
            font-weight: 600;
            font-size: 0.875rem;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            border: none;
            text-decoration: none !important;
        }

        .btn-modern-primary {
            background: linear-gradient(135deg, #4f46e5 0%, #3b82f6 100%);
            color: #ffffff !important;
            box-shadow: 0 4px 14px rgba(79, 70, 229, 0.25);
        }

        .btn-modern-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(79, 70, 229, 0.35);
        }

        .btn-modern-secondary {
            background: #f1f5f9;
            color: #475569 !important;
            border: 1px solid #e2e8f0;
        }

        .btn-modern-secondary:hover {
            background: #e2e8f0;
            color: #1e293b !important;
            transform: translateY(-2px);
        }

        /* Breadcrumbs Navigation */
        .fm-breadcrumb-nav {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.875rem;
            color: #64748b;
            flex-wrap: wrap;
            margin-bottom: 16px;
        }

        .fm-breadcrumb-nav a {
            color: #64748b;
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .fm-breadcrumb-nav a:hover {
            color: #4f46e5;
        }

        .fm-breadcrumb-nav .active {
            color: #1e293b;
            font-weight: 600;
        }

        /* Explorer Toolbar */
        .explorer-toolbar {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 12px 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 24px;
        }

        .search-box-explorer {
            position: relative;
            min-width: 260px;
            max-width: 380px;
            flex-grow: 1;
        }

        .search-input-explorer {
            width: 100%;
            padding: 8px 14px 8px 38px;
            border-radius: 10px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            font-size: 0.875rem;
            transition: all 0.2s ease;
        }

        .search-input-explorer:focus {
            outline: none;
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.12);
        }

        .search-icon-explorer {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 0.95rem;
        }

        .filter-chip {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.775rem;
            font-weight: 600;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #475569;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .filter-chip:hover, .filter-chip.active {
            background: #4f46e5;
            color: #ffffff;
            border-color: #4f46e5;
        }

        .view-toggle-group {
            background: #e2e8f0;
            padding: 3px;
            border-radius: 10px;
            display: inline-flex;
            gap: 2px;
        }

        .view-toggle-btn {
            border: none;
            background: transparent;
            color: #64748b;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .view-toggle-btn.active {
            background: #ffffff;
            color: #1e293b;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
        }

        /* Grid View Cards */
        .file-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 20px;
        }

        .file-card-item {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 18px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.02);
        }

        .file-card-item:hover {
            border-color: #4f46e5;
            transform: translateY(-4px);
            box-shadow: 0 12px 28px -6px rgba(79, 70, 229, 0.12);
        }

        .file-card-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 12px;
        }

        .file-badge-ext {
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.5px;
            padding: 3px 8px;
            border-radius: 6px;
            text-transform: uppercase;
        }

        .ext-pdf { background: #fee2e2; color: #dc2626; }
        .ext-word { background: #dbeafe; color: #2563eb; }
        .ext-excel { background: #dcfce7; color: #16a34a; }
        .ext-default { background: #f1f5f9; color: #64748b; }

        .file-icon-wrapper {
            height: 72px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.8rem;
            margin-bottom: 12px;
            transition: transform 0.2s ease;
        }

        .file-card-item:hover .file-icon-wrapper {
            transform: scale(1.08);
        }

        .file-card-title {
            font-weight: 700;
            font-size: 0.925rem;
            color: #1e293b;
            line-height: 1.4;
            margin-bottom: 4px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            word-break: break-word;
            text-decoration: none !important;
        }

        .file-card-title:hover {
            color: #4f46e5;
        }

        .file-card-subtitle {
            font-size: 0.775rem;
            color: #94a3b8;
            margin-bottom: 14px;
        }

        .file-card-actions {
            display: flex;
            align-items: center;
            gap: 6px;
            border-top: 1px solid #f1f5f9;
            padding-top: 12px;
        }

        .btn-card-action {
            flex: 1;
            padding: 6px 10px;
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            text-decoration: none !important;
            transition: all 0.2s ease;
            border: 1px solid transparent;
        }

        .btn-card-preview {
            background: #eef2ff;
            color: #4f46e5;
            border-color: #c7d2fe;
        }
        .btn-card-preview:hover {
            background: #4f46e5;
            color: #ffffff;
        }

        .btn-card-download {
            background: #f1f5f9;
            color: #475569;
            border-color: #e2e8f0;
        }
        .btn-card-download:hover {
            background: #059669;
            color: #ffffff;
            border-color: #059669;
        }

        .btn-card-share {
            background: #f8fafc;
            color: #64748b;
            border-color: #e2e8f0;
            padding: 6px 10px;
            flex: 0 0 auto;
        }
        .btn-card-share:hover {
            background: #334155;
            color: #ffffff;
        }

        /* Table Styling */
        .table-modern-wrapper {
            border-radius: 14px;
            overflow: hidden;
            border: 1px solid #f1f5f9;
        }

        .table-modern {
            margin-bottom: 0 !important;
        }

        .table-modern thead {
            background: #f8fafc;
        }

        .table-modern thead th {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #64748b;
            font-weight: 700;
            padding: 14px 18px;
            border-bottom: 2px solid #e2e8f0;
        }

        .table-modern tbody tr {
            transition: background 0.2s ease;
        }

        .table-modern tbody tr:hover {
            background-color: #f8fafc;
        }

        .table-modern tbody td {
            padding: 16px 18px;
            vertical-align: middle;
            color: #334155;
            font-size: 0.925rem;
            border-color: #f1f5f9;
        }

        .shortlink-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 5px 10px;
            border-radius: 8px;
            font-size: 0.8rem;
            font-family: SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
            font-weight: 600;
            color: #4f46e5;
            text-decoration: none !important;
            transition: all 0.2s ease;
        }

        .shortlink-pill:hover {
            background: #eef2ff;
            border-color: #c7d2fe;
            color: #3730a3;
            transform: translateY(-1px);
        }

        .file-type-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
            margin-right: 12px;
            flex-shrink: 0;
        }

        .file-icon-pdf { background: #fee2e2; color: #dc2626; }
        .file-icon-word { background: #dbeafe; color: #2563eb; }
        .file-icon-excel { background: #dcfce7; color: #16a34a; }
        .file-icon-default { background: #f1f5f9; color: #64748b; }
    </style>

    @php
        $totalBytes = $category->files->sum('size');
        $formattedTotalSize = $totalBytes > 1048576 
            ? number_format($totalBytes / 1048576, 2) . ' MB' 
            : ($totalBytes > 1024 ? number_format($totalBytes / 1024, 1) . ' KB' : $totalBytes . ' B');
    @endphp

    <div class="multicolumn mt-100 section-padding custom-detail-section">
        <div class="media media-bg">
            <img src="{{ asset('home') }}/assets/img/contact/contact-bg.jpg" width="1920" height="883" loading="lazy" alt="Background image">
        </div>
        <div class="container">

            <!-- Breadcrumb Navigation -->
            <div class="fm-breadcrumb-nav" data-aos="fade-up">
                <a href="{{ route('root.index') }}"><i class="bi bi-house-door me-1"></i>Beranda</a>
                <i class="bi bi-chevron-right small text-muted"></i>
                <a href="{{ route('accreditation.index') }}">Akreditasi</a>
                <i class="bi bi-chevron-right small text-muted"></i>
                <a href="{{ route('accreditation.detail', $accreditation->id) }}">{{ $accreditation->prodi->nama ?? 'Prodi' }} ({{ $accreditation->year }})</a>
                <i class="bi bi-chevron-right small text-muted"></i>
                <span class="badge bg-light text-dark border px-2 py-0.5">{{ $category->kategori ?: 'Lainnya' }}</span>
                <i class="bi bi-chevron-right small text-muted"></i>
                <span class="active">{{ $category->name }}</span>
            </div>

            <!-- Folder Header Card -->
            <div class="section-header-card" data-aos="fade-up">
                <div class="d-flex align-items-start justify-content-between flex-wrap gap-3">
                    <div>
                        <div class="section-badge-header">
                            <i class="bi bi-folder2-open"></i>
                            <span>Kategori: {{ $category->kategori ?: 'Lainnya' }}</span>
                        </div>
                        <h2 class="heading text-40 mb-2" style="font-weight: 800; color: #0f172a;">
                            {{ $category->name }}
                        </h2>
                        <p class="text-muted mb-0" style="font-size: 1rem;">
                            <i class="bi bi-mortarboard me-1 text-primary"></i> {{ $accreditation->prodi->nama ?? 'Program Studi' }} &bull;
                            <i class="bi bi-award me-1 text-warning"></i> {{ $accreditation->name }} ({{ $accreditation->year }})
                        </p>
                        @if($category->description)
                            <p class="text-secondary small mt-3 mb-0 bg-light p-2.5 rounded-3">
                                <i class="bi bi-info-circle me-1 text-primary"></i> {{ $category->description }}
                            </p>
                        @endif
                    </div>

                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <a href="{{ route('accreditation.detail', $accreditation->id) }}" class="btn-modern-action btn-modern-secondary">
                            <i class="bi bi-arrow-left"></i> Kembali ke Akreditasi
                        </a>
                        <button type="button" class="btn-modern-action btn-modern-primary btn-copy-link-main" data-link="{{ url('/s/f' . $category->id) }}" title="Salin short link folder ({{ url('/s/f' . $category->id) }})">
                            <i class="bi bi-share-fill"></i> Salin Short Link Folder
                        </button>
                    </div>
                </div>
            </div>

            <!-- Explorer Content Card -->
            <div class="section-header-card p-4" data-aos="fade-up">
                
                <!-- Explorer Toolbar -->
                <div class="explorer-toolbar">
                    <!-- Search Input -->
                    <div class="search-box-explorer">
                        <i class="bi bi-search search-icon-explorer"></i>
                        <input type="text" id="fmSearchInput" class="search-input-explorer" placeholder="Cari nama berkas di folder ini...">
                    </div>

                    <!-- Extension Filter Chips -->
                    <div class="d-flex align-items-center gap-1 flex-wrap">
                        <button type="button" class="filter-chip active" data-filter="all">Semua ({{ $category->files->count() }})</button>
                        <button type="button" class="filter-chip" data-filter="pdf"><i class="bi bi-file-earmark-pdf text-danger"></i> PDF</button>
                        <button type="button" class="filter-chip" data-filter="word"><i class="bi bi-file-earmark-word text-primary"></i> Word</button>
                        <button type="button" class="filter-chip" data-filter="excel"><i class="bi bi-file-earmark-excel text-success"></i> Excel</button>
                    </div>

                    <!-- View Switcher & Stats -->
                    <div class="d-flex align-items-center gap-3">
                        <span class="text-muted small d-none d-lg-inline">
                            Ukuran: <strong>{{ $formattedTotalSize }}</strong>
                        </span>
                        <div class="view-toggle-group">
                            <button type="button" id="btnViewGrid" class="view-toggle-btn active" title="Tampilan Grid (Kartu)">
                                <i class="bi bi-grid-fill"></i> Grid
                            </button>
                            <button type="button" id="btnViewList" class="view-toggle-btn" title="Tampilan List (Tabel)">
                                <i class="bi bi-list-ul"></i> List
                            </button>
                        </div>
                    </div>
                </div>

                @if($category->files->count())
                    
                    <!-- A. GRID VIEW -->
                    <div id="fmGridView" class="file-grid">
                        @foreach($category->files as $file)
                            @php
                                $ext = strtolower(pathinfo($file->original_name ?? $file->name, PATHINFO_EXTENSION));
                                $badgeClass = 'ext-default';
                                $iconColor = '#64748b';
                                $iconClass = 'bi-file-earmark-text';
                                $filterType = 'other';

                                if (in_array($ext, ['pdf'])) {
                                    $badgeClass = 'ext-pdf';
                                    $iconColor = '#ef4444';
                                    $iconClass = 'bi-file-earmark-pdf-fill';
                                    $filterType = 'pdf';
                                } elseif (in_array($ext, ['doc', 'docx'])) {
                                    $badgeClass = 'ext-word';
                                    $iconColor = '#2563eb';
                                    $iconClass = 'bi-file-earmark-word-fill';
                                    $filterType = 'word';
                                } elseif (in_array($ext, ['xls', 'xlsx', 'csv'])) {
                                    $badgeClass = 'ext-excel';
                                    $iconColor = '#10b981';
                                    $iconClass = 'bi-file-earmark-excel-fill';
                                    $filterType = 'excel';
                                }

                                $fileSizeStr = $file->size > 1048576 
                                    ? number_format($file->size / 1048576, 2) . ' MB' 
                                    : ($file->size > 1024 ? number_format($file->size / 1024, 1) . ' KB' : ($file->size ? $file->size . ' B' : '-'));

                                $shortCode = $file->short_code;
                                $shortLinkUrl = url('/s/' . $shortCode);

                                $pathSegments = explode('/', ltrim(str_replace('\\', '/', $file->path), '/'));
                                $fileSubfolder = count($pathSegments) > 6 ? $pathSegments[count($pathSegments) - 2] : null;
                            @endphp

                            <div class="file-card-item fm-item" data-type="{{ $filterType }}" data-name="{{ strtolower($file->name . ' ' . $file->original_name . ' ' . $fileSubfolder) }}">
                                <div class="file-card-top">
                                    <span class="file-badge-ext {{ $badgeClass }}">{{ strtoupper($ext ?: 'FILE') }}</span>
                                    <div class="d-flex align-items-center gap-1">
                                        @if($fileSubfolder)
                                            <span class="badge bg-light text-secondary border px-1.5 py-0.5" style="font-size: 0.7rem;" title="Subfolder: {{ $fileSubfolder }}">
                                                <i class="bi bi-folder-fill me-0.5 text-warning"></i>{{ $fileSubfolder }}
                                            </span>
                                        @endif
                                        <span class="text-muted extra-small" style="font-size: 0.75rem;">{{ $fileSizeStr }}</span>
                                    </div>
                                </div>

                                <a href="{{ route('dakung-prodi.preview', $file->id) }}" target="_blank" class="text-center text-decoration-none" title="Klik untuk membuka file: {{ $file->name }}">
                                    <div class="file-icon-wrapper" style="color: {{ $iconColor }};">
                                        <i class="bi {{ $iconClass }}"></i>
                                    </div>
                                    <div class="file-card-title">
                                        {{ $file->name }}
                                    </div>
                                </a>

                                <div class="file-card-subtitle text-center text-truncate" title="{{ $file->original_name }}">
                                    <i class="bi bi-paperclip"></i> {{ $file->original_name }}
                                </div>

                                <div class="file-card-actions">
                                    <a href="{{ route('dakung-prodi.preview', $file->id) }}" target="_blank" class="btn-card-action btn-card-preview" title="Buka & Review Dokumen">
                                        <i class="bi bi-eye-fill"></i> Buka File
                                    </a>
                                    <a href="{{ route('dakung-prodi.download', $file->id) }}" class="btn-card-action btn-card-download" title="Unduh File Fisik">
                                        <i class="bi bi-download"></i> Unduh
                                    </a>
                                    <button type="button" class="btn-card-action btn-card-share btn-copy-shortlink" data-link="{{ $shortLinkUrl }}" title="Salin Short Link ({{ $shortLinkUrl }})">
                                        <i class="bi bi-link-45deg"></i>
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- B. LIST VIEW -->
                    <div id="fmListView" class="table-responsive table-modern-wrapper d-none">
                        <table class="table table-modern align-middle">
                            <thead>
                                <tr>
                                    <th width="4%" class="text-center">No</th>
                                    <th>Nama Dokumen</th>
                                    <th width="10%">Tipe</th>
                                    <th width="10%">Ukuran</th>
                                    <th width="12%">Diunggah</th>
                                    <th width="20%" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($category->files as $lidx => $file)
                                    @php
                                        $ext = strtolower(pathinfo($file->original_name ?? $file->name, PATHINFO_EXTENSION));
                                        $badgeClass = 'ext-default';
                                        $iconClass = 'file-icon-default';
                                        $biIcon = 'bi-file-earmark-text';
                                        $filterType = 'other';

                                        if (in_array($ext, ['pdf'])) {
                                            $badgeClass = 'ext-pdf';
                                            $iconClass = 'file-icon-pdf';
                                            $biIcon = 'bi-file-earmark-pdf-fill';
                                            $filterType = 'pdf';
                                        } elseif (in_array($ext, ['doc', 'docx'])) {
                                            $badgeClass = 'ext-word';
                                            $iconClass = 'file-icon-word';
                                            $biIcon = 'bi-file-earmark-word-fill';
                                            $filterType = 'word';
                                        } elseif (in_array($ext, ['xls', 'xlsx', 'csv'])) {
                                            $badgeClass = 'ext-excel';
                                            $iconClass = 'file-icon-excel';
                                            $biIcon = 'bi-file-earmark-excel-fill';
                                            $filterType = 'excel';
                                        }

                                        $fileSizeStr = $file->size > 1048576 
                                            ? number_format($file->size / 1048576, 2) . ' MB' 
                                            : ($file->size > 1024 ? number_format($file->size / 1024, 1) . ' KB' : ($file->size ? $file->size . ' B' : '-'));

                                        $shortCode = $file->short_code;
                                        $shortLinkUrl = url('/s/' . $shortCode);

                                        $pathSegments = explode('/', ltrim(str_replace('\\', '/', $file->path), '/'));
                                        $fileSubfolder = count($pathSegments) > 6 ? $pathSegments[count($pathSegments) - 2] : null;
                                    @endphp
                                    <tr class="fm-item" data-type="{{ $filterType }}" data-name="{{ strtolower($file->name . ' ' . $file->original_name . ' ' . $fileSubfolder) }}">
                                        <td class="text-center text-muted fw-bold">{{ $lidx + 1 }}</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="file-type-icon {{ $iconClass }}">
                                                    <i class="bi {{ $biIcon }}"></i>
                                                </div>
                                                <div>
                                                    <div class="d-flex align-items-center gap-1.5 flex-wrap">
                                                        <a href="{{ route('dakung-prodi.preview', $file->id) }}" target="_blank" class="fw-bold text-dark text-decoration-none" title="Buka file ini">
                                                            {{ $file->name }} <i class="bi bi-box-arrow-up-right ms-1 text-muted" style="font-size: 0.75rem;"></i>
                                                        </a>
                                                        @if($fileSubfolder)
                                                            <span class="badge bg-light text-secondary border px-1.5 py-0.5" style="font-size: 0.7rem;">
                                                                <i class="bi bi-folder-fill me-0.5 text-warning"></i>{{ $fileSubfolder }}
                                                            </span>
                                                        @endif
                                                    </div>
                                                    @if($file->original_name && $file->original_name !== $file->name)
                                                        <div class="text-muted extra-small" style="font-size: 0.775rem;">
                                                            <i class="bi bi-paperclip"></i> {{ $file->original_name }}
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="file-badge-ext {{ $badgeClass }}">{{ strtoupper($ext) }}</span>
                                        </td>
                                        <td class="text-muted fw-semibold">{{ $fileSizeStr }}</td>
                                        <td class="text-muted small">{{ $file->created_at ? $file->created_at->format('d M Y') : '-' }}</td>
                                        <td class="text-center">
                                            <div class="d-flex align-items-center justify-content-center gap-1">
                                                <a href="{{ route('dakung-prodi.preview', $file->id) }}" target="_blank" class="btn btn-sm btn-outline-primary py-1 px-2.5" title="Buka & Review File">
                                                    <i class="bi bi-eye-fill me-1"></i> Buka
                                                </a>
                                                <a href="{{ route('dakung-prodi.download', $file->id) }}" class="btn btn-sm btn-outline-secondary py-1 px-2.5" title="Unduh File">
                                                    <i class="bi bi-download me-1"></i> Unduh
                                                </a>
                                                <button type="button" class="btn btn-sm btn-light border py-1 px-2 btn-copy-shortlink" data-link="{{ $shortLinkUrl }}" title="Salin Short Link ({{ $shortLinkUrl }})">
                                                    <i class="bi bi-clipboard"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- No Search Results Found -->
                    <div id="fmNoSearchResults" class="text-center py-5 d-none">
                        <i class="bi bi-search text-muted" style="font-size: 2.5rem;"></i>
                        <h6 class="fw-bold text-secondary mt-3">Tidak Ada Berkas yang Cocok</h6>
                        <p class="text-muted small">Coba gunakan kata kunci pencarian yang lain.</p>
                    </div>

                @else
                    <!-- Empty Folder State -->
                    <div class="text-center py-5">
                        <div class="d-inline-flex p-4 rounded-circle bg-light mb-3">
                            <i class="bi bi-folder2-open text-muted" style="font-size: 3.5rem;"></i>
                        </div>
                        <h5 class="fw-bold text-secondary">Folder Masih Kosong</h5>
                        <p class="text-muted small max-w-400 mx-auto">
                            Belum ada berkas dokumen yang diunggah ke dalam folder instrumen <strong>{{ $category->name }}</strong>.
                        </p>
                    </div>
                @endif

            </div>

        </div>
    </div>
@endsection

@push('script')
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            // View Switcher (Grid vs List)
            const btnViewGrid = document.getElementById("btnViewGrid");
            const btnViewList = document.getElementById("btnViewList");
            const fmGridView = document.getElementById("fmGridView");
            const fmListView = document.getElementById("fmListView");

            if (btnViewGrid && btnViewList && fmGridView && fmListView) {
                btnViewGrid.addEventListener("click", () => {
                    btnViewGrid.classList.add("active");
                    btnViewList.classList.remove("active");
                    fmGridView.classList.remove("d-none");
                    fmListView.classList.add("d-none");
                });

                btnViewList.addEventListener("click", () => {
                    btnViewList.classList.add("active");
                    btnViewGrid.classList.remove("active");
                    fmListView.classList.remove("d-none");
                    fmGridView.classList.add("d-none");
                });
            }

            // Realtime Search & Filtering
            const searchInput = document.getElementById("fmSearchInput");
            const filterChips = document.querySelectorAll(".filter-chip");
            const items = document.querySelectorAll(".fm-item");
            const noResults = document.getElementById("fmNoSearchResults");

            let activeFilter = 'all';

            function filterItems() {
                const query = searchInput ? searchInput.value.toLowerCase().trim() : '';
                let visibleCount = 0;

                items.forEach(item => {
                    const name = item.getAttribute("data-name") || '';
                    const type = item.getAttribute("data-type") || '';

                    const matchesQuery = !query || name.includes(query);
                    const matchesType = activeFilter === 'all' || type === activeFilter;

                    if (matchesQuery && matchesType) {
                        item.style.display = "";
                        visibleCount++;
                    } else {
                        item.style.display = "none";
                    }
                });

                if (noResults) {
                    if (visibleCount === 0 && items.length > 0) {
                        noResults.classList.remove("d-none");
                    } else {
                        noResults.classList.add("d-none");
                    }
                }
            }

            if (searchInput) {
                searchInput.addEventListener("input", filterItems);
            }

            // Auto-filter from URL query param if opened via Group / Subfolder Short Link
            const urlParams = new URLSearchParams(window.location.search);
            const groupParam = urlParams.get('group') || urlParams.get('subfolder');
            if (groupParam && searchInput) {
                const cleanGroupText = groupParam.replace(/[-_]+/g, ' ').trim();
                searchInput.value = cleanGroupText;
                filterItems();
            }

            filterChips.forEach(chip => {
                chip.addEventListener("click", function() {
                    filterChips.forEach(c => c.classList.remove("active"));
                    this.classList.add("active");
                    activeFilter = this.getAttribute("data-filter");
                    filterItems();
                });
            });

            // Copy Link Feedback
            const copyButtons = document.querySelectorAll('.btn-copy-shortlink, .btn-copy-link-main');
            copyButtons.forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    const link = this.getAttribute('data-link');
                    if (!link) return;
                    navigator.clipboard.writeText(link).then(() => {
                        const originalHtml = this.innerHTML;
                        this.innerHTML = '<i class="bi bi-check2 text-white"></i> Tersalin!';
                        this.style.background = '#10b981';
                        this.style.color = '#ffffff';
                        this.style.borderColor = '#10b981';

                        setTimeout(() => {
                            this.innerHTML = originalHtml;
                            this.style.background = '';
                            this.style.color = '';
                            this.style.borderColor = '';
                        }, 2000);
                    }).catch(err => {
                        console.error('Failed to copy link: ', err);
                    });
                });
            });
        });
    </script>
@endpush
