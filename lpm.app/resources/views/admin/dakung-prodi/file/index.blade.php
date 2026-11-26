@extends('layouts.admin.template')
@section('title', 'Manage Files - Dakung Prodi')
@section('content')
    <div class="alert alert-solid-info d-flex align-items-center justify-content-between flex-wrap gap-2" role="alert">
        <div class="d-flex align-items-center">
            <span class="alert-icon rounded me-2">
                <i class="ti ti-info-circle"></i>
            </span>
            <div>
                <strong>Instrumen / Accordion:</strong> {{ $dakungProdiCategory->name }} &bull; Kategori: <strong>{{ $dakungProdiCategory->kategori ?: '-' }}</strong> ({{ $dakungProdiCategory->accreditation->prodi->nama ?? 'Prodi' }} - {{ $dakungProdiCategory->accreditation->year ?? '' }})
            </div>
        </div>
    </div>

    <div class="card" id="card-dakung-prodi-file">
        <div class="card-datatable table-responsive pt-0">
            <table class="datatables-basic table table-hover" id="table-1">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Keterangan</th>
                        <th>Nama Asli File</th>
                        <th class="text-center">Akses Berkas</th>
                        <th class="text-center">Status GDrive</th>
                        <th>Action</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>

    <!-- Modal new record -->
    <div class="offcanvas offcanvas-end" id="new-record">
        <div class="offcanvas-header border-bottom">
            <h5 class="offcanvas-title">Upload File</h5>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body flex-grow-1">
            <form class="record pt-0 row g-2" id="form-new-record"
                action="{{ route('admin.dakung-prodi.file.store', $dakungProdiCategory->id) }}"
                method="POST" enctype="multipart/form-data">
                @csrf
                @include('admin.dakung-prodi.file.form')
                <div class="col-sm-12 mt-4">
                    <button type="submit" class="btn btn-primary data-submit me-sm-4 me-1">Submit</button>
                    <button type="reset" class="btn btn-outline-secondary" data-bs-dismiss="offcanvas">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal edit record -->
    <div class="offcanvas offcanvas-end" id="edit-record">
        <div class="offcanvas-header border-bottom">
            <h5 class="offcanvas-title">Edit File Info</h5>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body flex-grow-1">
            <form class="record pt-0 row g-2" id="form-edit-record"
                action="{{ route('admin.dakung-prodi.file.update', $dakungProdiCategory->id) }}"
                method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <input type="hidden" name="id">
                @include('admin.dakung-prodi.file.form')
                <div class="col-sm-12 mt-4">
                    <button type="submit" class="btn btn-primary data-submit me-sm-4 me-1">Submit</button>
                    <button type="reset" class="btn btn-outline-secondary" data-bs-dismiss="offcanvas">Cancel</button>
                </div>
            </form>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        var offCanvasNewRecord = new bootstrap.Offcanvas($('#new-record'));
        var offCanvasEditRecord = new bootstrap.Offcanvas($('#edit-record'));

        $(document).on('click', '#new-record-button', function() {
            offCanvasNewRecord.show();
            $('#form-new-record').trigger("reset");
            $('#form-new-record #file').attr('required', 'required');
            $('#form-new-record #file').attr('multiple', 'multiple');
            $('#form-new-record #file').attr('name', 'files[]');
            $('#form-new-record #name').removeAttr('required');
            $('#form-new-record #name-help').show();
            $('#form-new-record [name="folder_name"]').val('').closest('.col-sm-12').show();
            $('#form-new-record #file-help').html('<i class="ti ti-info-circle me-1"></i>Dapat memilih beberapa file sekaligus atau arsip <strong>.ZIP / .TAR / .TAR.GZ</strong> (sistem akan otomatis mengekstrak berkas di dalamnya).').show();
        });

        $(document).on('click', '.edit-record-button', function() {
            $('#form-edit-record [name="id"]').val($(this).data('id'));
            $('#form-edit-record [name="name"]').val($(this).data('name')).attr('required', 'required');
            $('#form-edit-record #file').removeAttr('required').removeAttr('multiple').attr('name', 'file');
            $('#form-edit-record [name="folder_name"]').closest('.col-sm-12').hide();
            $('#form-edit-record #name-help').hide();
            $('#form-edit-record #file-help').text('Biarkan kosong jika tidak ingin mengubah file saat edit.').show();
            offCanvasEditRecord.show();
        });

        // Preview dan ringkasan pilihan file
        $(document).on('change', '#form-new-record #file', function() {
            var files = this.files;
            var summaryEl = $('#form-new-record #file-selected-summary');
            if (!files || files.length === 0) {
                summaryEl.hide().empty();
                return;
            }

            var totalSize = 0;
            var isArchive = false;
            var archiveName = '';
            for (var i = 0; i < files.length; i++) {
                totalSize += files[i].size;
                var ext = files[i].name.split('.').pop().toLowerCase();
                if (['zip', 'tar', 'gz', 'tgz'].indexOf(ext) !== -1 || files[i].name.toLowerCase().endsWith('.tar.gz')) {
                    isArchive = true;
                    archiveName = files[i].name;
                }
            }

            var sizeStr = totalSize > 1048576 
                ? (totalSize / 1048576).toFixed(2) + ' MB' 
                : (totalSize > 1024 ? (totalSize / 1024).toFixed(1) + ' KB' : totalSize + ' B');

            if (isArchive && files.length === 1) {
                summaryEl.html(`
                    <div class="alert alert-info py-2 px-3 small mb-0 d-flex align-items-center">
                        <i class="ti ti-file-zip ti-sm me-2"></i>
                        <div>
                            Arsip <strong>${archiveName}</strong> (${sizeStr}) terdeteksi.<br>
                            <span class="text-muted">Sistem akan mengekstrak otomatis seluruh dokumen di dalam arsip ini.</span>
                        </div>
                    </div>
                `).show();
            } else if (files.length > 1) {
                summaryEl.html(`
                    <div class="alert alert-primary py-2 px-3 small mb-0 d-flex align-items-center">
                        <i class="ti ti-files ti-sm me-2"></i>
                        <div>
                            <strong>${files.length} berkas dipilih</strong> (Total: ${sizeStr}).<br>
                            <span class="text-muted">Semua berkas akan diunggah dan disimpan ke server.</span>
                        </div>
                    </div>
                `).show();
            } else {
                summaryEl.html(`
                    <div class="alert alert-light border py-1.5 px-3 small mb-0">
                        <i class="ti ti-file me-1"></i>1 berkas dipilih: <strong>${files[0].name}</strong> (${sizeStr})
                    </div>
                `).show();
            }
        });

        // Submit form tambah berkas / arsip
        $(document).on('submit', '#form-new-record', async function(e) {
            e.preventDefault();

            var form = $(this);
            var fileInput = form.find('#file')[0];
            var files = fileInput.files;

            if (!files || files.length === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Pilih Berkas',
                    text: 'Pilih setidaknya satu berkas dokumen atau arsip ZIP/TAR untuk diunggah.',
                    customClass: { confirmButton: 'btn btn-primary' },
                    buttonsStyling: false
                });
                return;
            }

            var submitBtn = form.find('button[type="submit"]');
            var cancelBtn = form.find('button[type="reset"]');
            var originalBtnHtml = submitBtn.html();
            var actionUrl = form.attr('action');
            var folderName = form.find('[name="folder_name"]').val();
            var docName = form.find('[name="name"]').val();

            submitBtn.prop('disabled', true);
            cancelBtn.prop('disabled', true);

            try {
                // Batching jika jumlah file lebih dari 15 agar tidak terkena limit server (misal max_file_uploads = 20)
                var chunkSize = 15;
                if (files.length > chunkSize) {
                    var totalFiles = files.length;
                    var totalBatches = Math.ceil(totalFiles / chunkSize);
                    var totalUploaded = 0;

                    for (var b = 0; b < totalBatches; b++) {
                        var start = b * chunkSize;
                        var end = Math.min(start + chunkSize, totalFiles);
                        var batchFiles = Array.from(files).slice(start, end);

                        submitBtn.html(`<span class="spinner-border spinner-border-sm me-1" role="status"></span> Batch ${b + 1}/${totalBatches} (${batchFiles.length} berkas)...`);

                        var formData = new FormData();
                        formData.append('_token', $('meta[name="csrf-token"]').attr('content') || form.find('[name="_token"]').val());
                        if (folderName) formData.append('folder_name', folderName);
                        if (docName && totalFiles === 1) formData.append('name', docName);

                        for (var f = 0; f < batchFiles.length; f++) {
                            formData.append('files[]', batchFiles[f]);
                        }

                        var response = await $.ajax({
                            type: "POST",
                            url: actionUrl,
                            data: formData,
                            processData: false,
                            contentType: false,
                        });

                        if (!response.status) {
                            throw new Error(response.message || `Gagal mengunggah pada batch ${b + 1}`);
                        }
                        totalUploaded += (response.total || batchFiles.length);
                    }

                    showToastr('success', 'Berhasil', `Berhasil mengunggah seluruh ${totalUploaded} berkas dokumen.`);
                } else {
                    // Single request (1-15 files atau ZIP/TAR archive)
                    var isArchive = false;
                    for (var i = 0; i < files.length; i++) {
                        var ext = files[i].name.split('.').pop().toLowerCase();
                        if (['zip', 'tar', 'gz', 'tgz'].indexOf(ext) !== -1 || files[i].name.toLowerCase().endsWith('.tar.gz')) {
                            isArchive = true;
                            break;
                        }
                    }

                    var spinnerText = isArchive ? 'Mengunggah & Mengekstrak Arsip...' : 'Mengunggah Berkas...';
                    submitBtn.html(`<span class="spinner-border spinner-border-sm me-1" role="status"></span> ${spinnerText}`);

                    var singleFormData = new FormData(form[0]);
                    var response = await $.ajax({
                        type: "POST",
                        url: actionUrl,
                        data: singleFormData,
                        processData: false,
                        contentType: false,
                    });

                    if (!response.status) {
                        throw new Error(response.message || 'Gagal memproses unggahan.');
                    }

                    showToastr(response.type, response.type, response.message);
                }

                offCanvasNewRecord.hide();
                form[0].reset();
                $('#form-new-record #file-selected-summary').hide().empty();
                if (typeof dataTable !== "undefined" && dataTable !== null) {
                    dataTable.ajax.reload(null, false);
                }
            } catch (err) {
                var errText = err.responseJSON && err.responseJSON.message 
                    ? err.responseJSON.message 
                    : (err.message || 'Terjadi kesalahan saat mengunggah.');
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal Mengunggah',
                    text: errText,
                    customClass: { confirmButton: 'btn btn-primary' },
                    buttonsStyling: false
                });
            } finally {
                submitBtn.prop('disabled', false).html(originalBtnHtml);
                cancelBtn.prop('disabled', false);
            }
        });

        $(document).on('submit', '#form-edit-record', function(e) {
            e.preventDefault();
            ajaxRequestDt(e, offCanvasEditRecord, dataTable);
        });

        $(document).on('submit', '.form-delete-record', function(e) {
            e.preventDefault();
            var name = $(e.target).find('input[name="nama"]').val();
            Swal.fire({
                title: `Hapus file ${name}?`,
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete it!',
                customClass: {
                    confirmButton: 'btn btn-primary me-3',
                    cancelButton: 'btn btn-label-secondary'
                },
                buttonsStyling: false
            }).then(function(result) {
                if (result.value) {
                    $.ajax({
                        type: "POST",
                        url: "{{ route('admin.dakung-prodi.file.delete', $dakungProdiCategory->id) }}",
                        data: new FormData($(e.target)[0]),
                        contentType: false,
                        processData: false,
                        success: function(response) {
                            showToastr(response.type, response.type, response.message);
                            dataTable.ajax.reload(null, false);
                        },
                    });
                }
            });
        });
    </script>

    <script>
        var dataTable = initDataTables('table-1', 'loader-dakung-prodi-file', 'card-dakung-prodi-file', 'new-record-button', false,
            'File', "{{ route('admin.dakung-prodi.file.data', $dakungProdiCategory->id) }}",
            [{
                    data: "name",
                    name: "name",
                    className: "align-middle",
                },
                {
                    data: "original_name",
                    name: "original_name",
                    className: "align-middle",
                },
                {
                    data: "path",
                    name: "path",
                    className: "align-middle text-center",
                    orderable: false,
                    searchable: false,
                },
                {
                    data: "upload_status",
                    name: "upload_status",
                    className: "align-middle text-center",
                    orderable: false,
                    searchable: false,
                },
                {
                    data: "action",
                    name: "action",
                    className: "align-middle text-center",
                    searchable: false,
                    orderable: false,
                },
            ], [], false, 1
        );
    </script>
@endpush
