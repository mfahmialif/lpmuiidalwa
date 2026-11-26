@extends('layouts.home.template')
@section('title', 'Accreditation - LPM UII Dalwa')
@section('content')

    <style>
        .custom-detail-section {
            background: linear-gradient(180deg, #f8fafc 0%, #ffffff 100%);
            padding-bottom: 80px;
        }

        .section-header-card {
            background: #ffffff;
            border: 1px solid rgba(226, 232, 240, 0.8);
            border-radius: 20px;
            padding: 32px;
            box-shadow: 0 10px 30px -10px rgba(0, 0, 0, 0.05);
            margin-bottom: 28px;
        }

        .search-box-wrapper {
            position: relative;
        }

        .search-box-wrapper .search-icon {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 1.2rem;
            transition: all 0.3s ease;
        }

        .search-input-custom {
            padding-left: 50px !important;
            padding-right: 20px !important;
            height: 54px;
            border-radius: 14px !important;
            border: 1.5px solid #e2e8f0 !important;
            background: #ffffff !important;
            font-size: 0.95rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.02);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
        }

        .search-input-custom:focus {
            border-color: #4f46e5 !important;
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.12) !important;
        }

        .search-input-custom:focus + .search-icon {
            color: #4f46e5;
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

        /* Modern Accordion Customization */
        .modern-accordion-item {
            border: 1px solid #e2e8f0 !important;
            border-radius: 16px !important;
            overflow: hidden;
            background: #ffffff;
            margin-bottom: 16px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.03);
            transition: all 0.3s ease;
        }

        .modern-accordion-item:hover {
            border-color: #cbd5e1 !important;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.06);
        }

        .modern-accordion-button {
            background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%) !important;
            padding: 20px 24px !important;
            font-size: 1.05rem;
            color: #1e293b !important;
            border: none !important;
            box-shadow: none !important;
            transition: all 0.3s ease;
        }

        .modern-accordion-button:not(.collapsed) {
            background: linear-gradient(135deg, #eef2ff 0%, #f0fdf4 100%) !important;
            color: #312e81 !important;
            border-bottom: 1px solid #e0e7ff !important;
        }

        .modern-accordion-button::after {
            background-size: 1.1rem;
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .badge-file-count {
            background: rgba(79, 70, 229, 0.1);
            color: #4f46e5;
            font-size: 0.8rem;
            font-weight: 600;
            padding: 6px 14px;
            border-radius: 20px;
            letter-spacing: 0.3px;
        }

        .modern-accordion-button:not(.collapsed) .badge-file-count {
            background: #4f46e5;
            color: #ffffff;
        }

        /* Table Styling */
        .table-modern-wrapper {
            border-radius: 12px;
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

        /* Action Buttons Pill */
        .btn-table-action {
            border-radius: 10px;
            padding: 6px 14px;
            font-size: 0.825rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s ease;
            text-decoration: none !important;
        }

        .btn-table-preview {
            background: rgba(14, 165, 233, 0.1);
            color: #0284c7;
            border: 1px solid rgba(14, 165, 233, 0.2);
        }

        .btn-table-preview:hover {
            background: #0284c7;
            color: #ffffff;
            transform: translateY(-1px);
        }

        .btn-table-download {
            background: rgba(16, 185, 129, 0.1);
            color: #059669;
            border: 1px solid rgba(16, 185, 129, 0.2);
        }

        .btn-table-download:hover {
            background: #059669;
            color: #ffffff;
            transform: translateY(-1px);
        }

        .btn-table-copy {
            background: #f1f5f9;
            color: #64748b;
            border: 1px solid #e2e8f0;
        }

        .btn-table-copy:hover {
            background: #475569;
            color: #ffffff;
            transform: translateY(-1px);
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

        /* File Icon Badges */
        .file-type-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            margin-right: 12px;
            flex-shrink: 0;
        }

        .file-icon-pdf { background: #fee2e2; color: #dc2626; }
        .file-icon-word { background: #dbeafe; color: #2563eb; }
        .file-icon-excel { background: #dcfce7; color: #16a34a; }
        .file-icon-default { background: #f1f5f9; color: #64748b; }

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

        .badge-kategori {
            background: rgba(14, 165, 233, 0.1);
            color: #0284c7;
            border: 1px solid rgba(14, 165, 233, 0.2);
            font-size: 0.75rem;
            padding: 4px 10px;
            border-radius: 6px;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .folder-path-box {
            background: #f8fafc;
            border: 1px dashed #cbd5e1;
            border-radius: 12px;
            padding: 10px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        .subfolder-group-card {
            border-radius: 12px;
            background: #ffffff;
        }

        .subfolder-header {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            transition: all 0.2s ease;
        }

        .subfolder-header:hover {
            background: #f1f5f9 !important;
            border-color: #cbd5e1 !important;
        }

        .folder-path-code {
            font-family: SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
            font-size: 0.825rem;
            color: #1e293b;
            background: #ffffff;
            padding: 4px 10px;
            border-radius: 6px;
            border: 1px solid #e2e8f0;
            word-break: break-all;
        }

        .text-hover-primary {
            transition: color 0.2s ease;
        }
        .text-hover-primary:hover {
            color: #4f46e5 !important;
        }
    </style>

    <div class="multicolumn mt-100 section-padding custom-detail-section">
        <div class="container">

            <!-- Header Banner Card -->
            <div class="section-header-card text-center" data-aos="fade-up">
                <div class="section-badge-header">
                    <i class="bi bi-shield-check"></i>
                    <span>Accreditation Documents</span>
                </div>
                <h2 class="heading text-50 mb-3" style="font-weight: 800; color: #0f172a;">
                    Dokumen & Instrument Akreditasi
                </h2>
                <p class="text-muted max-w-600 mx-auto" style="font-size: 1rem; color: #64748b;">
                    Akses dan unduh berkas akreditasi prodi serta dokumen instrumen pendukung (SAPTO) secara transparan dan terstruktur.
                </p>

                {{-- Search & Controls (Disabled)
                <div class="mt-4 pt-3 border-top">
                    <div class="row g-3 align-items-center">
                        <div class="col-lg-8">
                            <div class="search-box-wrapper">
                                <input type="text" id="searchReq" class="form-control search-input-custom" placeholder="Cari kode, nama instrumen, atau judul dokumen...">
                                <i class="bi bi-search search-icon"></i>
                            </div>
                        </div>
                        <div class="col-lg-4 d-flex justify-content-lg-end gap-2">
                            <button id="expandAll" class="btn-modern-action btn-modern-primary w-100 w-lg-auto justify-content-center">
                                <i class="bi bi-arrows-angle-expand"></i> Expand All
                            </button>
                            <button id="collapseAll" class="btn-modern-action btn-modern-secondary w-100 w-lg-auto justify-content-center">
                                <i class="bi bi-arrows-angle-contract"></i> Collapse All
                            </button>
                        </div>
                    </div>
                </div>
                --}}
            </div>

            {{-- Requirements Section (Disabled)
            <div class="section-header-card p-4 mb-4" data-aos="fade-up">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <div class="file-type-icon file-icon-word m-0" style="width: 32px; height: 32px;">
                        <i class="bi bi-folder-symlink" style="font-size: 0.95rem;"></i>
                    </div>
                    <h4 class="m-0" style="font-weight: 700; color: #1e293b; font-size: 1.25rem;">Standard Requirements</h4>
                </div>

                <div class="multicolumn-inner">
                    @if ($requirements->count())
                        @include('components.requirement-tree', ['requirements' => $requirements])
                    @else
                        <div class="alert alert-light border border-dashed text-center p-4 rounded-3 text-muted mb-0">
                            <i class="bi bi-inbox text-30 mb-2 d-block"></i>
                            Belum ada dokumen requirements tersedia.
                        </div>
                    @endif
                </div>
            </div>
            --}}

            <!-- Dakung Prodi (SABTO) Section -->
            <div class="section-header-card p-4" data-aos="fade-up">
                <div class="d-flex align-items-center justify-content-between mb-4 pb-3 border-bottom">
                    <div class="d-flex align-items-center gap-2">
                        <div class="file-type-icon file-icon-pdf m-0" style="width: 36px; height: 36px; background: rgba(79, 70, 229, 0.1); color: #4f46e5;">
                            <i class="bi bi-journal-text" style="font-size: 1.1rem;"></i>
                        </div>
                        <div>
                            <h4 class="m-0" style="font-weight: 700; color: #1e293b; font-size: 1.25rem;">Dakung Prodi</h4>
                            <span class="text-muted small">Kelompok dokumen instrumen berdasarkan kriteria akreditasi prodi</span>
                        </div>
                    </div>
                    <span class="badge rounded-pill bg-light text-dark border px-3 py-2 fw-semibold">
                        {{ $dakungProdiCategories->count() }} Categories
                    </span>
                </div>

                <div class="multicolumn-inner">
                    @if ($dakungProdiCategories->count())
                        @php
                            $groupedCategories = $dakungProdiCategories->groupBy(function($item) {
                                return $item->kategori ?: 'Lainnya';
                            });
                        @endphp

                        @foreach($groupedCategories as $kategoriName => $categories)
                            <div class="mb-5">
                                <div class="d-flex align-items-center mb-3 pb-2" style="border-bottom: 2px solid #e2e8f0;">
                                    <h5 class="m-0 fw-bold" style="color: #334155;">
                                        <i class="bi bi-tags-fill me-2" style="color: #4f46e5;"></i>Kategori: {{ $kategoriName }}
                                    </h5>
                                    <span class="badge rounded-pill bg-light text-dark border ms-3 px-2 py-1" style="font-size: 0.75rem;">
                                        {{ $categories->count() }} Instrumen
                                    </span>
                                </div>
                                
                                <div class="accordion accordion-flush" id="accordionSabto{{ Str::slug($kategoriName) }}">
                                    @foreach ($categories->sortBy('order_index') as $idx => $category)
                                        @php
                                            $safeProdi = trim(preg_replace('/[<>:"\/\\\\|?*]/', '_', $accreditation->prodi->nama ?? 'Umum'));
                                            $safeKategori = trim(preg_replace('/[<>:"\/\\\\|?*]/', '_', $category->kategori ?: 'Lainnya'));
                                            $safeButir = trim(preg_replace('/[<>:"\/\\\\|?*]/', '_', $category->name ?: 'Butir'));
                                            $folderRelativePath = "documents/dakung-prodi/{$safeProdi}/{$safeKategori}/{$safeButir}";
                                            $folderServerPath = "public_html/{$folderRelativePath}";
                                        @endphp
                                        <div class="accordion-item modern-accordion-item">
                                            <h2 class="accordion-header" id="headingSabto{{ $category->id }}">
                                                <button class="accordion-button modern-accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSabto{{ $category->id }}" aria-expanded="false" aria-controls="collapseSabto{{ $category->id }}">
                                                    <div class="d-flex align-items-center justify-content-between w-100 me-3">
                                                        <div class="d-flex align-items-center gap-2">
                                                            <i class="bi bi-file-earmark-code text-primary me-1"></i>
                                                            <span class="fw-bold">{{ $category->name }}</span>
                                                            @if($category->description)
                                                                <span class="text-muted small fw-normal ms-2 d-none d-md-inline">— {{ $category->description }}</span>
                                                            @endif
                                                        </div>
                                                <span class="badge badge-file-count me-2">
                                                    <i class="bi bi-paperclip me-1"></i>{{ $category->files->count() }} Files
                                                </span>
                                            </div>
                                        </button>
                                    </h2>
                                    <div id="collapseSabto{{ $category->id }}" class="accordion-collapse collapse" aria-labelledby="headingSabto{{ $category->id }}" data-bs-parent="#accordionSabto{{ Str::slug($kategoriName) }}">
                                        <div class="accordion-body p-4 bg-white">
                                            
                                            @php
                                                $folderWebUrl = route('dakung-prodi.folder', $category->id);
                                                $folderShortUrl = url('/s/f' . $category->id);
                                            @endphp
                                            <!-- Folder Link Info Box -->
                                            <div class="folder-path-box mb-3">
                                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                                    <span class="badge bg-primary-subtle text-primary fw-semibold px-2.5 py-1.5" style="font-size: 0.825rem;">
                                                        <i class="bi bi-folder2-open me-1"></i> Folder: {{ $category->name }}
                                                    </span>
                                                    <span class="text-muted small">
                                                        ({{ $category->files->count() }} Berkas)
                                                    </span>
                                                </div>
                                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                                    <a href="{{ $folderWebUrl }}" target="_blank" class="btn btn-sm btn-outline-primary py-1 px-2.5" title="Buka Halaman Khusus Folder Ini">
                                                        <i class="bi bi-box-arrow-up-right me-1"></i> Buka Folder
                                                    </a>
                                                    <button type="button" class="btn btn-sm btn-primary py-1 px-2.5 btn-copy-folder" data-path="{{ $folderShortUrl }}" title="Salin Short Link Folder ({{ $folderShortUrl }})">
                                                        <i class="bi bi-link-45deg me-1"></i> Salin Short Link Folder
                                                    </button>
                                                </div>
                                            </div>

                                            @if($category->description)
                                                <p class="text-muted small mb-3 d-md-none bg-light p-2 rounded">
                                                    <i class="bi bi-info-circle me-1"></i> {{ $category->description }}
                                                </p>
                                            @endif

                                             @if($category->files->count())
                                                @php
                                                    $rawFiles = $category->files;
                                                    
                                                    // Grouping algorithm for similar files or subfolders
                                                    $potentialGroups = [];
                                                    foreach ($rawFiles as $fKey => $fObj) {
                                                        $fPath = ltrim(str_replace('\\', '/', $fObj->path), '/');
                                                        $pathParts = explode('/', $fPath);
                                                        
                                                        $grpName = null;
                                                        // 1. Explicit subfolder in path
                                                        if (count($pathParts) > 6) {
                                                            $grpName = trim($pathParts[count($pathParts) - 2]);
                                                        }
                                                        
                                                        // 2. Name prefix matching (e.g. "SK Yudisium 2022" -> "SK Yudisium")
                                                        if (!$grpName) {
                                                            $baseName = pathinfo($fObj->name, PATHINFO_FILENAME);
                                                            $cleanName = trim(preg_replace('/[_\-]+/', ' ', $baseName));
                                                            $prefix = preg_replace('/\s+(?:20\d{2}|19\d{2}|\d+|[IVXLCDM]+|[A-Z]|\(.*\)|\[.*\])\b.*$/i', '', $cleanName);
                                                            $prefix = trim($prefix);
                                                            if (strlen($prefix) >= 3 && $prefix !== $cleanName) {
                                                                $grpName = $prefix;
                                                            }
                                                        }
                                                        
                                                        if ($grpName) {
                                                            $potentialGroups[$grpName][] = $fObj;
                                                        }
                                                    }
                                                    
                                                    // Keep groups that have >= 2 files or explicit subfolder
                                                    $groupedFiles = [];
                                                    $assignedIds = [];
                                                    foreach ($potentialGroups as $gName => $gFileList) {
                                                        $hasSubfolder = count(explode('/', ltrim(str_replace('\\', '/', $gFileList[0]->path), '/'))) > 6;
                                                        if (count($gFileList) >= 2 || $hasSubfolder) {
                                                            $groupedFiles[$gName] = $gFileList;
                                                            foreach ($gFileList as $gItem) {
                                                                $assignedIds[$gItem->id] = true;
                                                            }
                                                        }
                                                    }
                                                    
                                                    $standaloneFiles = $rawFiles->reject(function($item) use ($assignedIds) {
                                                        return isset($assignedIds[$item->id]);
                                                    });
                                                @endphp

                                                {{-- 1. RENDER GROUPED SUBFOLDERS --}}
                                                @foreach($groupedFiles as $groupName => $groupFileList)
                                                    @php
                                                        $subfolderShortUrl = url('/s/f' . $category->id . '?group=' . urlencode(Str::slug($groupName)));
                                                        $subfolderWebUrl = route('dakung-prodi.folder', ['category' => $category->id, 'group' => Str::slug($groupName)]);
                                                        $groupCollapseId = 'subCollapse_' . $category->id . '_' . Str::slug($groupName);
                                                    @endphp
                                                    <div class="subfolder-group-card mb-3">
                                                        <div class="subfolder-header d-flex align-items-center justify-content-between flex-wrap gap-2 p-2.5 bg-light rounded-3 border" data-bs-toggle="collapse" data-bs-target="#{{ $groupCollapseId }}" style="cursor: pointer;">
                                                            <div class="d-flex align-items-center gap-2">
                                                                <span class="badge bg-warning-subtle text-warning-emphasis p-1.5 rounded-2">
                                                                    <i class="bi bi-folder-fill fs-6 text-warning"></i>
                                                                </span>
                                                                <div>
                                                                    <strong class="text-dark">{{ $groupName }}</strong>
                                                                    <span class="badge bg-secondary-subtle text-secondary ms-1.5" style="font-size: 0.725rem;">{{ count($groupFileList) }} Berkas</span>
                                                                </div>
                                                            </div>
                                                            <div class="d-flex align-items-center gap-1.5 flex-wrap" onclick="event.stopPropagation();">
                                                                <a href="{{ $subfolderWebUrl }}" target="_blank" class="btn btn-sm btn-outline-primary py-0.5 px-2 text-nowrap" style="font-size: 0.775rem;" title="Buka Halaman Khusus Folder {{ $groupName }}">
                                                                    <i class="bi bi-box-arrow-up-right me-1"></i> Buka Folder
                                                                </a>
                                                                <button type="button" class="btn btn-sm btn-primary py-0.5 px-2 text-nowrap btn-copy-folder" data-path="{{ $subfolderShortUrl }}" style="font-size: 0.775rem;" title="Salin Short Link Folder ({{ $subfolderShortUrl }})">
                                                                    <i class="bi bi-link-45deg me-1"></i> Short Link Folder
                                                                </button>
                                                                <span class="text-muted ms-1"><i class="bi bi-chevron-down"></i></span>
                                                            </div>
                                                        </div>
                                                        <div id="{{ $groupCollapseId }}" class="collapse show mt-2">
                                                            <div class="table-responsive table-modern-wrapper border-start border-3 border-warning ps-1">
                                                                <table class="table table-modern align-middle mb-0">
                                                                    <tbody>
                                                                        @foreach($groupFileList as $gfidx => $file)
                                                                            @php
                                                                                $ext = strtolower(pathinfo($file->original_name ?? $file->name, PATHINFO_EXTENSION));
                                                                                $iconClass = 'file-icon-default';
                                                                                $biIcon = 'bi-file-earmark-text';
                                                                                if (in_array($ext, ['pdf'])) {
                                                                                    $iconClass = 'file-icon-pdf';
                                                                                    $biIcon = 'bi-file-earmark-pdf';
                                                                                } elseif (in_array($ext, ['doc', 'docx'])) {
                                                                                    $iconClass = 'file-icon-word';
                                                                                    $biIcon = 'bi-file-earmark-word';
                                                                                } elseif (in_array($ext, ['xls', 'xlsx', 'csv'])) {
                                                                                    $iconClass = 'file-icon-excel';
                                                                                    $biIcon = 'bi-file-earmark-excel';
                                                                                }
                                                                                $shortCode = $file->short_code;
                                                                                $shortLinkUrl = url('/s/' . $shortCode);
                                                                            @endphp
                                                                            <tr>
                                                                                <td width="5%" class="text-center fw-semibold text-muted">{{ $gfidx + 1 }}</td>
                                                                                <td>
                                                                                    <div class="d-flex align-items-center">
                                                                                        <div class="file-type-icon {{ $iconClass }}">
                                                                                            <i class="bi {{ $biIcon }}"></i>
                                                                                        </div>
                                                                                        <div>
                                                                                            <a href="{{ route('dakung-prodi.preview', $file->id) }}" target="_blank" class="fw-bold text-dark text-decoration-none text-hover-primary" style="font-size: 0.925rem;" title="Klik untuk membuka file">
                                                                                                {{ $file->name }} <i class="bi bi-box-arrow-up-right ms-1 text-muted" style="font-size: 0.725rem;"></i>
                                                                                            </a>
                                                                                            @if($file->original_name && $file->original_name !== $file->name)
                                                                                                <div class="text-muted extra-small" style="font-size: 0.75rem;">
                                                                                                    <i class="bi bi-paperclip me-1"></i>{{ $file->original_name }}
                                                                                                </div>
                                                                                            @endif
                                                                                        </div>
                                                                                    </div>
                                                                                </td>
                                                                                <td width="11%" class="text-center">
                                                                                    <a href="{{ route('dakung-prodi.preview', $file->id) }}" target="_blank" class="btn-table-action btn-table-preview" title="Buka / Preview File">
                                                                                        <i class="bi bi-eye-fill"></i> Buka File
                                                                                    </a>
                                                                                </td>
                                                                                <td width="11%" class="text-center">
                                                                                    <a href="{{ route('dakung-prodi.download', $file->id) }}" class="btn-table-action btn-table-download" title="Download File">
                                                                                        <i class="bi bi-cloud-arrow-down-fill"></i> Unduh
                                                                                    </a>
                                                                                </td>
                                                                                <td width="20%" class="text-center">
                                                                                    <div class="d-flex align-items-center justify-content-center gap-1">
                                                                                        <a href="{{ $shortLinkUrl }}" target="_blank" class="shortlink-pill" title="Short Link: {{ $shortLinkUrl }}">
                                                                                            <i class="bi bi-link-45deg"></i>
                                                                                            <span>/s/{{ $shortCode }}</span>
                                                                                        </a>
                                                                                        <button type="button" class="btn-table-action btn-table-copy btn-copy-link" data-link="{{ $shortLinkUrl }}" title="Salin Short Link">
                                                                                            <i class="bi bi-clipboard"></i>
                                                                                        </button>
                                                                                    </div>
                                                                                </td>
                                                                            </tr>
                                                                        @endforeach
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach

                                                {{-- 2. RENDER STANDALONE FILES --}}
                                                @if($standaloneFiles->count())
                                                    @if(count($groupedFiles) > 0)
                                                        <div class="d-flex align-items-center gap-2 mt-4 mb-2">
                                                            <span class="badge bg-light text-dark border px-2 py-1" style="font-size: 0.775rem;">
                                                                <i class="bi bi-files me-1"></i> Berkas Lainnya
                                                            </span>
                                                        </div>
                                                    @endif
                                                    <div class="table-responsive table-modern-wrapper">
                                                        <table class="table table-modern align-middle">
                                                            <thead>
                                                                <tr>
                                                                    <th width="5%" class="text-center">No</th>
                                                                    <th>Nama Berkas</th>
                                                                    <th width="11%" class="text-center">Preview</th>
                                                                    <th width="11%" class="text-center">Unduh</th>
                                                                    <th width="20%" class="text-center">Link Dokumen</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @foreach($standaloneFiles as $sfidx => $file)
                                                                    @php
                                                                        $ext = strtolower(pathinfo($file->original_name ?? $file->name, PATHINFO_EXTENSION));
                                                                        $iconClass = 'file-icon-default';
                                                                        $biIcon = 'bi-file-earmark-text';
                                                                        if (in_array($ext, ['pdf'])) {
                                                                            $iconClass = 'file-icon-pdf';
                                                                            $biIcon = 'bi-file-earmark-pdf';
                                                                        } elseif (in_array($ext, ['doc', 'docx'])) {
                                                                            $iconClass = 'file-icon-word';
                                                                            $biIcon = 'bi-file-earmark-word';
                                                                        } elseif (in_array($ext, ['xls', 'xlsx', 'csv'])) {
                                                                            $iconClass = 'file-icon-excel';
                                                                            $biIcon = 'bi-file-earmark-excel';
                                                                        }
                                                                        $shortCode = $file->short_code;
                                                                        $shortLinkUrl = url('/s/' . $shortCode);
                                                                    @endphp
                                                                    <tr>
                                                                        <td class="text-center fw-semibold text-muted">{{ $sfidx + 1 }}</td>
                                                                        <td>
                                                                            <div class="d-flex align-items-center">
                                                                                <div class="file-type-icon {{ $iconClass }}">
                                                                                    <i class="bi {{ $biIcon }}"></i>
                                                                                </div>
                                                                                <div>
                                                                                    <a href="{{ route('dakung-prodi.preview', $file->id) }}" target="_blank" class="fw-bold text-dark text-decoration-none text-hover-primary mb-0 d-inline-block" style="font-size: 0.95rem;" title="Klik untuk membuka file">
                                                                                        {{ $file->name }} <i class="bi bi-box-arrow-up-right ms-1 text-muted" style="font-size: 0.75rem;"></i>
                                                                                    </a>
                                                                                    @if($file->original_name && $file->original_name !== $file->name)
                                                                                        <div class="text-muted extra-small" style="font-size: 0.775rem;">
                                                                                            <i class="bi bi-paperclip me-1"></i>{{ $file->original_name }}
                                                                                        </div>
                                                                                    @endif
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="text-center">
                                                                            <a href="{{ route('dakung-prodi.preview', $file->id) }}" target="_blank" class="btn-table-action btn-table-preview" title="Buka / Preview File">
                                                                                <i class="bi bi-eye-fill"></i> Buka File
                                                                            </a>
                                                                        </td>
                                                                        <td class="text-center">
                                                                            <a href="{{ route('dakung-prodi.download', $file->id) }}" class="btn-table-action btn-table-download" title="Download File">
                                                                                <i class="bi bi-cloud-arrow-down-fill"></i> Unduh
                                                                            </a>
                                                                        </td>
                                                                        <td class="text-center">
                                                                            <div class="d-flex align-items-center justify-content-center gap-1">
                                                                                <a href="{{ $shortLinkUrl }}" target="_blank" class="shortlink-pill" title="Buka Dokumen (Short Link): {{ $shortLinkUrl }}">
                                                                                    <i class="bi bi-link-45deg"></i>
                                                                                    <span>/s/{{ $shortCode }}</span>
                                                                                </a>
                                                                                <button type="button" class="btn-table-action btn-table-copy btn-copy-link" data-link="{{ $shortLinkUrl }}" title="Salin Short Link ({{ $shortLinkUrl }})">
                                                                                    <i class="bi bi-clipboard"></i>
                                                                                </button>
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                @endif
                                            @else
                                                <div class="text-center py-4 bg-light rounded-3">
                                                    <i class="bi bi-folder2-open text-muted" style="font-size: 2rem;"></i>
                                                    <p class="text-muted small mb-0 mt-2">Belum ada file yang diunggah pada instrumen ini.</p>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                                </div>
                            </div>
                        @endforeach
                    @else
                            <div class="alert alert-light border text-center p-4 rounded-3 text-muted mb-0">
                                <i class="bi bi-journal-x text-30 mb-2 d-block"></i>
                                Belum ada instrumen SABTO yang didaftarkan untuk akreditasi ini.
                            </div>
                        @endif
                    </div>
                </div>

            </div>
    </div>
@endsection

@push('script')
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const searchInput = document.getElementById("searchReq");
            const items = document.querySelectorAll(".modern-accordion-item, .req-tree-item");

            if (searchInput) {
                searchInput.addEventListener("input", function() {
                    const q = this.value.toLowerCase().trim();

                    items.forEach(item => {
                        const text = item.innerText.toLowerCase();
                        if (!q) {
                            item.style.display = "";
                        } else {
                            item.style.display = text.includes(q) ? "" : "none";
                        }
                    });
                });
            }
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const expandAllBtn = document.getElementById("expandAll");
            const collapseAllBtn = document.getElementById("collapseAll");
            const collapses = document.querySelectorAll(".accordion-collapse");
            const toggleButtons = document.querySelectorAll(".req-toggle-btn[aria-expanded]");

            if (expandAllBtn) {
                expandAllBtn.addEventListener("click", () => {
                    collapses.forEach(el => {
                        el.classList.add("show");
                        el.style.height = "auto";
                    });
                    toggleButtons.forEach(btn => {
                        btn.setAttribute("aria-expanded", "true");
                    });
                });
            }

            if (collapseAllBtn) {
                collapseAllBtn.addEventListener("click", () => {
                    collapses.forEach(el => {
                        el.classList.remove("show");
                        el.style.height = "0";
                    });
                    toggleButtons.forEach(btn => {
                        btn.setAttribute("aria-expanded", "false");
                    });
                });
            }
            
            // Script for copy link feedback
            const copyButtons = document.querySelectorAll('.btn-copy-link');
            copyButtons.forEach(btn => {
                btn.addEventListener('click', function() {
                    const link = this.getAttribute('data-link');
                    if (!link) return;
                    navigator.clipboard.writeText(link).then(() => {
                        const originalHtml = this.innerHTML;
                        this.innerHTML = '<i class="bi bi-check2 text-white"></i>';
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

            // Script for copy folder path / share link feedback
            const copyFolderButtons = document.querySelectorAll('.btn-copy-folder');
            copyFolderButtons.forEach(btn => {
                btn.addEventListener('click', function() {
                    const path = this.getAttribute('data-path');
                    if (!path) return;
                    navigator.clipboard.writeText(path).then(() => {
                        const originalHtml = this.innerHTML;
                        this.innerHTML = '<i class="bi bi-check2 me-1"></i> Tersalin!';
                        const isPrimary = this.classList.contains('btn-primary');
                        this.classList.remove('btn-light', 'btn-primary');
                        this.classList.add('btn-success', 'text-white');

                        setTimeout(() => {
                            this.innerHTML = originalHtml;
                            this.classList.remove('btn-success', 'text-white');
                            if (isPrimary) {
                                this.classList.add('btn-primary');
                            } else {
                                this.classList.add('btn-light');
                            }
                        }, 2000);
                    }).catch(err => {
                        console.error('Failed to copy folder link: ', err);
                    });
                });
            });

            // Auto-expand accordion if URL contains hash or category parameter
            const urlParams = new URLSearchParams(window.location.search);
            const categoryParam = urlParams.get('category');
            const hash = window.location.hash;

            let targetCollapse = null;
            if (categoryParam) {
                targetCollapse = document.getElementById('collapseSabto' + categoryParam);
            } else if (hash && hash.startsWith('#collapseSabto')) {
                targetCollapse = document.querySelector(hash);
            }

            if (targetCollapse) {
                const bsCollapse = new bootstrap.Collapse(targetCollapse, { toggle: true });
                setTimeout(() => {
                    targetCollapse.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }, 300);
            }
        });
    </script>
@endpush
