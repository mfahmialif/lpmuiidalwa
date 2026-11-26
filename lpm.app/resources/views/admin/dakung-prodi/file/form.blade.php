<div class="col-sm-12">
    <label class="form-label" for="folder_name">Nama Folder / Subfolder (Opsional)</label>
    <div class="input-group">
        <span class="input-group-text"><i class="ti ti-folder"></i></span>
        <input type="text" id="folder_name" class="form-control" name="folder_name" placeholder="Misal: Bukti_Fisik_2024 (Opsional)" />
    </div>
    <small class="text-muted d-block mt-1" id="folder-help">
        <i class="ti ti-info-circle me-1"></i>Jika diisi, berkas akan tersimpan di dalam subfolder ini (baik di server lokal maupun Google Drive).
    </small>
</div>
<div class="col-sm-12">
    <label class="form-label" for="name">Nama File / Keterangan</label>
    <input type="text" id="name" class="form-control" name="name" placeholder="Dokumen Bukti... (Opsional jika upload banyak / ZIP)" />
    <small class="text-muted d-block mt-1" id="name-help">Kosongkan jika upload banyak/ZIP (nama file asli akan digunakan otomatis).</small>
</div>
<div class="col-sm-12">
    <label class="form-label" for="file">Upload File Dokumen / Arsip ZIP/TAR (Max 100MB)</label>
    <input type="file" id="file" class="form-control" name="files[]" multiple accept=".pdf,.doc,.docx,.rtf,.odt,.xls,.xlsx,.csv,.ods,.ppt,.pptx,.odp,.txt,.png,.jpg,.jpeg,.webp,.gif,.bmp,.svg,.zip,.rar,.7z,.tar,.tar.gz,.tgz,.gz" />
    <small class="text-muted d-block mt-1" id="file-help">
        <i class="ti ti-info-circle me-1"></i>Dapat memilih banyak berkas sekaligus (20+ berkas) atau arsip <strong>.ZIP / .TAR / .TAR.GZ</strong> (otomatis diekstrak menjadi berkas-berkas dokumen).
    </small>
    <div id="file-selected-summary" class="mt-2" style="display: none;"></div>
</div>
