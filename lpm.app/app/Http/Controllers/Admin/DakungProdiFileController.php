<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DakungProdiCategory;
use App\Models\DakungProdiFile;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Jobs\UploadDakungToGDriveJob;

class DakungProdiFileController extends Controller
{
    public function index(DakungProdiCategory $dakungProdiCategory)
    {
        return view('admin.dakung-prodi.file.index', compact('dakungProdiCategory'));
    }

    public function data(DakungProdiCategory $dakungProdiCategory, Request $request)
    {
        $search = request('search.value');
        $data   = DakungProdiFile::where('dakung_prodi_category_id', $dakungProdiCategory->id);

        return DataTables::of($data)
            ->addIndexColumn()
            ->filter(function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->orWhere('name', 'LIKE', "%$search%");
                    $query->orWhere('original_name', 'LIKE', "%$search%");
                });
            })
            ->editColumn('path', function ($row) {
                $previewUrl = route('dakung-prodi.preview', $row->id);
                $downloadUrl = route('dakung-prodi.download', $row->id);
                return '<div class="d-inline-flex align-items-center gap-1">
                    <a href="' . $previewUrl . '" target="_blank" class="btn btn-sm btn-primary py-1 px-2.5 text-nowrap" title="Buka & Review Dokumen">
                        <i class="ti ti-eye me-1"></i> Buka File
                    </a>
                    <a href="' . $downloadUrl . '" class="btn btn-sm btn-label-secondary py-1 px-2" title="Unduh File">
                        <i class="ti ti-download"></i>
                    </a>
                </div>';
            })
            ->addColumn('upload_status', function ($row) {
                if ($row->upload_status === 'pending') {
                    return '<span class="badge bg-warning">Menunggu Upload Drive</span>';
                } else if ($row->upload_status === 'uploaded') {
                    return '<span class="badge bg-success">Tersimpan di Drive</span>';
                } else if ($row->upload_status === 'failed') {
                    return '<span class="badge bg-danger">Gagal Upload Drive</span>';
                }
                return '';
            })
            ->addColumn('action', function ($row) use ($dakungProdiCategory) {
                $actionButtons = '
                        <div class="d-inline-block">
                            <a href="javascript:;" class="btn btn-sm btn-text-secondary rounded-pill btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                <i class="ti ti-dots-vertical ti-md"></i>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end m-0">
                                <li>
                                    <button class="dropdown-item edit-record-button"
                                        data-id="' . $row->id . '"
                                        data-name="' . $row->name . '"
                                        >Edit Info</button></li>
                                    <div class="dropdown-divider"></div>
                                <li>
                                    <form class="form-delete-record">
                                    ' . method_field('DELETE') . csrf_field() . '
                                        <input type="hidden" name="id" value="' . $row->id . '">
                                        <input type="hidden" name="nama" value="' . $row->name . '">
                                        <button type="submit" class="dropdown-item text-danger">
                                            Delete
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>';
                return $actionButtons;
            })
            ->rawColumns(['action', 'path', 'upload_status'])
            ->toJson();
    }

    private function getPublicDirectory($subpath = '')
    {
        if (is_dir(base_path('../public_html'))) {
            $base = base_path('../public_html');
        } else {
            $base = public_path();
        }
        return $subpath ? $base . '/' . ltrim($subpath, '/\\') : $base;
    }

    private function sanitizeFolderName(string $name): string
    {
        // Bersihkan karakter terlarang pada filesystem (Windows & Linux): \ / : * ? " < > |
        $clean = preg_replace('/[<>:"\/\\\\|?*]/', '_', $name);
        // Rapikan spasi dan titik di awal/akhir
        $clean = preg_replace('/\s+/', ' ', $clean);
        $clean = trim($clean, ". \t\n\r\0\x0B");
        return $clean ?: 'default';
    }

    private function getUploadSubfolder(DakungProdiCategory $dakungProdiCategory, ?string $customFolder = null): string
    {
        $dakungProdiCategory->loadMissing('accreditation.prodi');

        $prodiName = $dakungProdiCategory->accreditation->prodi->nama 
            ?? $dakungProdiCategory->accreditation->name 
            ?? 'Umum';
        $kategoriName = $dakungProdiCategory->kategori ?: 'Lainnya';
        $butirName = $dakungProdiCategory->name ?: 'Butir';

        $safeProdi = $this->sanitizeFolderName($prodiName);
        $safeKategori = $this->sanitizeFolderName($kategoriName);
        $safeButir = $this->sanitizeFolderName($butirName);

        $baseSubfolder = "documents/dakung-prodi/{$safeProdi}/{$safeKategori}/{$safeButir}";

        if ($customFolder && trim($customFolder) !== '') {
            $safeFolder = $this->sanitizeFolderName(trim($customFolder));
            return "{$baseSubfolder}/{$safeFolder}";
        }

        return $baseSubfolder;
    }

    private function deletePhysicalFile($path)
    {
        if (!$path) return;
        $possiblePaths = [
            base_path('../public_html/' . $path),
            public_path($path),
        ];
        foreach ($possiblePaths as $filePath) {
            if (file_exists($filePath)) {
                @unlink($filePath);
            }
        }
    }

    private function isForbiddenExtension(string $ext): bool
    {
        $forbidden = [
            'php', 'phtml', 'php3', 'php4', 'php5', 'php7', 'php8', 'phps', 
            'cgi', 'pl', 'asp', 'aspx', 'jsp', 'exe', 'bat', 'cmd', 'sh', 
            'bash', 'vbs', 'com', 'scr', 'msi', 'jar', 'htaccess', 'env'
        ];
        return in_array(strtolower($ext), $forbidden);
    }

    private function isAllowedDocumentExtension(string $ext): bool
    {
        $allowed = [
            'pdf', 'doc', 'docx', 'rtf', 'odt', 
            'xls', 'xlsx', 'csv', 'ods', 
            'ppt', 'pptx', 'odp', 'txt', 
            'png', 'jpg', 'jpeg', 'webp', 'gif', 'bmp', 'tif', 'tiff', 'svg', 
            'zip', 'rar', '7z', 'tar', 'gz', 'tgz',
            'mp4', 'mp3', 'm4a'
        ];
        return in_array(strtolower($ext), $allowed);
    }

    private function extractZipArchive(
        $archivePath,
        string $uploadDir,
        string $subfolder,
        DakungProdiCategory $dakungProdiCategory
    ): array {
        $createdFiles = [];
        $zip = new \ZipArchive();
        $openResult = $zip->open($archivePath);

        if ($openResult === true) {
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $entryName = $zip->getNameIndex($i);

                // Skip directories, hidden files, and macOS metadata
                if (substr($entryName, -1) === '/' || 
                    substr($entryName, -1) === '\\' ||
                    str_starts_with(basename($entryName), '.') || 
                    str_contains($entryName, '__MACOSX')) {
                    continue;
                }

                $origName = basename($entryName);
                $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
                if ($this->isForbiddenExtension($ext) || !$this->isAllowedDocumentExtension($ext)) {
                    continue;
                }

                $content = $zip->getFromIndex($i);
                if ($content === false || strlen($content) === 0) {
                    continue;
                }

                // Preserve internal subfolder hierarchy if any
                $internalDir = trim(dirname(str_replace('\\', '/', $entryName)), './');
                $targetDir = $uploadDir;
                $targetSubfolder = $subfolder;
                if ($internalDir && $internalDir !== '.') {
                    $safeInternal = implode('/', array_map([$this, 'sanitizeFolderName'], explode('/', $internalDir)));
                    $targetDir = $uploadDir . '/' . $safeInternal;
                    $targetSubfolder = $subfolder . '/' . $safeInternal;
                    if (!file_exists($targetDir)) {
                        mkdir($targetDir, 0755, true);
                    }
                }

                $filename = time() . '_' . uniqid() . '_' . $origName;
                $targetFile = $targetDir . '/' . $filename;
                file_put_contents($targetFile, $content);
                $size = strlen($content);
                $path = $targetSubfolder . '/' . $filename;

                $fileTitle = pathinfo($origName, PATHINFO_FILENAME);
                $fileTitle = trim(str_replace(['_', '-'], ' ', $fileTitle)) ?: $origName;

                $record = new DakungProdiFile();
                $record->dakung_prodi_category_id = $dakungProdiCategory->id;
                $record->name = $fileTitle;
                $record->path = $path;
                $record->original_name = $origName;
                $record->size = $size;
                $record->upload_status = 'pending';
                $record->save();

                if (!empty(env('GOOGLE_DRIVE_REFRESH_TOKEN')) && !empty(env('GOOGLE_DRIVE_CLIENT_ID'))) {
                    dispatch(new UploadDakungToGDriveJob($record->id));
                }
                $createdFiles[] = $record;
            }
            $zip->close();
        } else {
            \Log::error("Zip extraction failed to open archive. Code: " . $openResult);
        }

        return $createdFiles;
    }

    private function extractTarArchive(
        $archivePath,
        string $uploadDir,
        string $subfolder,
        DakungProdiCategory $dakungProdiCategory,
        string $clientOriginalName = ''
    ): array {
        $createdFiles = [];
        $tempExtractDir = storage_path('app/temp_extract_' . uniqid());

        // PharData requires a recognized extension (.tar, .tar.gz, .tgz).
        // Uploaded temp files have .tmp extension which PharData rejects.
        $isGz = str_ends_with(strtolower($clientOriginalName), '.tar.gz')
            || str_ends_with(strtolower($clientOriginalName), '.tgz')
            || str_ends_with(strtolower($clientOriginalName), '.gz');
        $tempTarFile = storage_path('app/temp_archive_' . uniqid() . ($isGz ? '.tar.gz' : '.tar'));

        try {
            copy($archivePath, $tempTarFile);

            if (!file_exists($tempExtractDir)) {
                mkdir($tempExtractDir, 0755, true);
            }

            $phar = new \PharData($tempTarFile);
            $phar->extractTo($tempExtractDir, null, true);

            $iterator = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($tempExtractDir, \RecursiveDirectoryIterator::SKIP_DOTS),
                \RecursiveIteratorIterator::LEAVES_ONLY
            );

            foreach ($iterator as $item) {
                if ($item->isFile()) {
                    $origName = $item->getFilename();
                    if (str_starts_with($origName, '.') || str_contains($item->getPathname(), '__MACOSX')) {
                        continue;
                    }

                    $ext = strtolower($item->getExtension());
                    if ($this->isForbiddenExtension($ext) || !$this->isAllowedDocumentExtension($ext)) {
                        continue;
                    }

                    // Preserve internal subfolder hierarchy if any
                    $relativePath = str_replace('\\', '/', substr($item->getPathname(), strlen($tempExtractDir)));
                    $relativePath = ltrim($relativePath, '/');
                    $internalDir = trim(dirname($relativePath), './');

                    $targetDir = $uploadDir;
                    $targetSubfolder = $subfolder;
                    if ($internalDir && $internalDir !== '.') {
                        $safeInternal = implode('/', array_map([$this, 'sanitizeFolderName'], explode('/', $internalDir)));
                        $targetDir = $uploadDir . '/' . $safeInternal;
                        $targetSubfolder = $subfolder . '/' . $safeInternal;
                        if (!file_exists($targetDir)) {
                            mkdir($targetDir, 0755, true);
                        }
                    }

                    $filename = time() . '_' . uniqid() . '_' . $origName;
                    $targetFile = $targetDir . '/' . $filename;
                    copy($item->getPathname(), $targetFile);

                    $size = $item->getSize();
                    $path = $targetSubfolder . '/' . $filename;

                    $fileTitle = pathinfo($origName, PATHINFO_FILENAME);
                    $fileTitle = trim(str_replace(['_', '-'], ' ', $fileTitle)) ?: $origName;

                    $record = new DakungProdiFile();
                    $record->dakung_prodi_category_id = $dakungProdiCategory->id;
                    $record->name = $fileTitle;
                    $record->path = $path;
                    $record->original_name = $origName;
                    $record->size = $size;
                    $record->upload_status = 'pending';
                    $record->save();

                    if (!empty(env('GOOGLE_DRIVE_REFRESH_TOKEN')) && !empty(env('GOOGLE_DRIVE_CLIENT_ID'))) {
                        dispatch(new UploadDakungToGDriveJob($record->id));
                    }
                    $createdFiles[] = $record;
                }
            }
        } catch (\Throwable $e) {
            \Log::error("Tar extraction error: " . $e->getMessage());
        } finally {
            if (isset($tempTarFile) && file_exists($tempTarFile)) {
                @unlink($tempTarFile);
            }
            if (file_exists($tempExtractDir)) {
                \Illuminate\Support\Facades\File::deleteDirectory($tempExtractDir);
            }
        }

        return $createdFiles;
    }

    private function saveUploadedDocument(
        $file,
        string $uploadDir,
        string $subfolder,
        DakungProdiCategory $dakungProdiCategory,
        ?string $customName = null
    ): DakungProdiFile {
        $originalName = $file->getClientOriginalName();
        $size = $file->getSize();
        $filename = time() . '_' . uniqid() . '_' . $originalName;

        $file->move($uploadDir, $filename);
        $path = $subfolder . '/' . $filename;

        $name = $customName ?: pathinfo($originalName, PATHINFO_FILENAME);

        $record = new DakungProdiFile();
        $record->dakung_prodi_category_id = $dakungProdiCategory->id;
        $record->name = $name;
        $record->path = $path;
        $record->original_name = $originalName;
        $record->size = $size;
        $record->upload_status = 'pending';
        $record->save();

        if (!empty(env('GOOGLE_DRIVE_REFRESH_TOKEN')) && !empty(env('GOOGLE_DRIVE_CLIENT_ID'))) {
            dispatch(new UploadDakungToGDriveJob($record->id));
        }

        return $record;
    }

    public function store(DakungProdiCategory $dakungProdiCategory, Request $request)
    {
        @ini_set('max_execution_time', '300');
        @set_time_limit(300);
        @ini_set('memory_limit', '512M');

        try {
            DB::beginTransaction();

            $files = [];
            if ($request->hasFile('files')) {
                $files = $request->file('files');
            } elseif ($request->hasFile('file')) {
                $files = [$request->file('file')];
            }

            if (!is_array($files)) {
                $files = [$files];
            }

            if (empty($files)) {
                if (empty($request->all()) && empty($_FILES) && isset($_SERVER['CONTENT_LENGTH']) && $_SERVER['CONTENT_LENGTH'] > 0) {
                    return response()->json([
                        'status'  => false,
                        'type'    => 'error',
                        'message' => 'Ukuran total berkas melebihi batas post_max_size server. Silakan kurangi ukuran atau jumlah berkas.',
                    ]);
                }

                return response()->json([
                    'status'  => false,
                    'type'    => 'error',
                    'message' => 'Pilih setidaknya satu berkas dokumen atau file ZIP/TAR untuk diunggah.',
                ]);
            }

            $customFolder = $request->folder_name ? trim($request->folder_name) : null;
            $subfolder = $this->getUploadSubfolder($dakungProdiCategory, $customFolder);
            $uploadDir = $this->getPublicDirectory($subfolder);
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $totalUploaded = 0;
            $archiveCount = 0;
            $customTitle = $request->name ? trim($request->name) : null;
            $isSingleFile = count($files) === 1;

            foreach ($files as $file) {
                if (!$file || !$file->isValid()) {
                    $err = $file ? $file->getErrorMessage() : 'Berkas tidak valid';
                    \Log::warning("Upload berkas tidak valid: " . $err);
                    continue;
                }

                $clientName = $file->getClientOriginalName();
                $lowerName = strtolower($clientName);
                $ext = strtolower($file->getClientOriginalExtension());
                $mimeType = strtolower($file->getClientMimeType() ?: '');

                $isZip = ($ext === 'zip') 
                    || str_ends_with($lowerName, '.zip')
                    || in_array($mimeType, ['application/zip', 'application/x-zip-compressed', 'multipart/x-zip']);

                $isTar = in_array($ext, ['tar', 'gz', 'tgz'])
                    || str_ends_with($lowerName, '.tar')
                    || str_ends_with($lowerName, '.tar.gz')
                    || str_ends_with($lowerName, '.tgz')
                    || in_array($mimeType, ['application/x-tar', 'application/tar', 'application/gzip', 'application/x-gzip']);

                // 1. ZIP Archive
                if ($isZip) {
                    $archiveCount++;
                    $extracted = $this->extractZipArchive($file->getRealPath(), $uploadDir, $subfolder, $dakungProdiCategory);
                    $totalUploaded += count($extracted);
                } 
                // 2. TAR / TAR.GZ / TGZ Archive
                elseif ($isTar) {
                    $archiveCount++;
                    $extracted = $this->extractTarArchive($file->getRealPath(), $uploadDir, $subfolder, $dakungProdiCategory, $clientName);
                    $totalUploaded += count($extracted);
                } 
                // 3. Regular Document
                else {
                    $title = ($isSingleFile && $customTitle) ? $customTitle : null;
                    $this->saveUploadedDocument($file, $uploadDir, $subfolder, $dakungProdiCategory, $title);
                    $totalUploaded++;
                }
            }

            if ($totalUploaded === 0) {
                DB::rollBack();
                return response()->json([
                    'status'  => false,
                    'type'    => 'error',
                    'message' => 'Tidak ada berkas valid yang berhasil diunggah atau diekstrak dari arsip.',
                ]);
            }

            DB::commit();

            $msg = $archiveCount > 0 
                ? "Berhasil mengekstrak dan menyimpan {$totalUploaded} berkas dokumen dari arsip."
                : "Berhasil mengunggah {$totalUploaded} berkas dokumen.";

            return response()->json([
                'status'  => true,
                'type'    => 'success',
                'message' => $msg,
                'total'   => $totalUploaded,
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            return response()->json([
                'status'  => false,
                'type'    => 'error',
                'message' => implode(' ', collect($e->errors())->flatten()->toArray()),
                'req'     => $request->all(),
            ]);
        } catch (\Throwable $th) {
            DB::rollback();
            \Log::error("DakungProdiFile store error: " . $th->getMessage());
            return response()->json([
                'status'  => false,
                'type'    => 'error',
                'message' => 'Gagal memproses unggahan: ' . $th->getMessage(),
            ]);
        }
    }

    public function update(DakungProdiCategory $dakungProdiCategory, Request $request)
    {
        try {
            DB::beginTransaction();
            $request->validate([
                'id'   => 'required',
                'name' => 'required|string',
                'file' => 'nullable|file|max:102400',
            ]);

            $dataStore = DakungProdiFile::findOrFail($request->id);
            $dataStore->name = $request->name;

            if ($request->hasFile('file')) {
                // Delete old file
                $this->deletePhysicalFile($dataStore->path);

                $file = $request->file('file');
                $originalName = $file->getClientOriginalName();
                $size = $file->getSize();
                
                $filename = time() . '_' . uniqid() . '_' . $originalName;
                $subfolder = $this->getUploadSubfolder($dakungProdiCategory);
                $uploadDir = $this->getPublicDirectory($subfolder);
                if (!file_exists($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }
                $file->move($uploadDir, $filename);
                $path = $subfolder . '/' . $filename;

                $dataStore->path = $path;
                $dataStore->original_name = $originalName;
                $dataStore->size = $size;
                $dataStore->upload_status = 'pending';
                $dataStore->gdrive_file_id = null;
            }

            $dataStore->save();

            if ($request->hasFile('file') && !empty(env('GOOGLE_DRIVE_REFRESH_TOKEN')) && !empty(env('GOOGLE_DRIVE_CLIENT_ID'))) {
                dispatch(new UploadDakungToGDriveJob($dataStore->id));
            }

            DB::commit();
            return [
                'status'  => true,
                'type'    => 'success',
                'message' => 'Berhasil memperbarui data berkas.',
            ];
        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            return response()->json([
                'status'  => false,
                'type'    => 'error',
                'message' => implode(' ', collect($e->errors())->flatten()->toArray()),
                'req'     => $request->all(),
            ]);
        } catch (\Throwable $th) {
            DB::rollback();
            return [
                'status'  => false,
                'type'    => 'error',
                'message' => $th->getMessage(),
            ];
        }
    }

    public function delete(DakungProdiCategory $dakungProdiCategory, Request $request)
    {
        try {
            DB::beginTransaction();
            $request->validate([
                'id' => 'required',
            ]);

            $dataStore = DakungProdiFile::findOrFail($request->id);
            $this->deletePhysicalFile($dataStore->path);
            $dataStore->delete();

            DB::commit();
            return [
                'status'  => true,
                'type'    => 'success',
                'message' => 'Success',
            ];
        } catch (\Throwable $th) {
            DB::rollback();
            return [
                'status'  => false,
                'type'    => 'error',
                'message' => $th->getMessage(),
            ];
        }
    }
}
