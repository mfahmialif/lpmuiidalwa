<?php

namespace App\Jobs;

use App\Models\DakungProdiFile;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use App\Services\GoogleDriveService;
use Exception;

class UploadDakungToGDriveJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $fileId;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($fileId)
    {
        $this->fileId = $fileId;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        // Jika Google Drive belum dikonfigurasi, lewati tanpa error
        if (empty(env('GOOGLE_DRIVE_CLIENT_ID')) || empty(env('GOOGLE_DRIVE_REFRESH_TOKEN'))) {
            return;
        }

        $dakungFile = DakungProdiFile::with('category.accreditation.prodi')->find($this->fileId);
        
        if (!$dakungFile) {
            return;
        }

        try {
            // Path lokal sementara
            $localPath = $dakungFile->path;
            
            // Format: DAKUNG WEBSITE LPM / Nama Prodi / Kategori (LED/LKPS) / Nama Butir / Nama File
            // Note: Since we set folderId in filesystems.php to point to DAKUNG WEBSITE LPM,
            // the root of 'google' disk is already inside DAKUNG WEBSITE LPM.
            $prodiName = $dakungFile->category->accreditation->prodi->nama 
                ?? $dakungFile->category->accreditation->name 
                ?? 'Umum';
            $categoryName = $dakungFile->category->kategori ?: 'Lainnya';
            $butirName = $dakungFile->category->name ?: 'Butir';
            $fileName = $dakungFile->original_name;

            // Remove invalid characters from names to avoid errors
            $prodiName = trim(preg_replace('/[<>:"\/\\\\|?*]/', '_', $prodiName));
            $categoryName = trim(preg_replace('/[<>:"\/\\\\|?*]/', '_', $categoryName));
            $butirName = trim(preg_replace('/[<>:"\/\\\\|?*]/', '_', $butirName));

            $possiblePaths = [
                base_path('../public_html/' . $localPath),
                public_path($localPath),
            ];
            $fullPath = null;
            foreach ($possiblePaths as $p) {
                if (file_exists($p)) {
                    $fullPath = $p;
                    break;
                }
            }

            if ($fullPath && file_exists($fullPath)) {
                $mimeType = mime_content_type($fullPath);
                
                // Ekstrak hierarki folder dari path: documents/dakung-prodi/{prodi}/{kategori}/{butir}/[subfolder]/...
                $cleanPath = ltrim(str_replace('\\', '/', $localPath), '/');
                $pathSegments = explode('/', $cleanPath);
                
                if (count($pathSegments) > 4 && $pathSegments[0] === 'documents' && $pathSegments[1] === 'dakung-prodi') {
                    $folderHierarchy = array_slice($pathSegments, 2, count($pathSegments) - 3);
                } else {
                    $folderHierarchy = [$prodiName, $categoryName, $butirName];
                }

                // Gunakan Service GoogleDriveService
                $gdriveService = new GoogleDriveService();
                $gdriveFileId = $gdriveService->uploadFileNestedFromPath(
                    $fullPath,
                    $fileName,
                    $mimeType,
                    $folderHierarchy
                );

                // Update database
                if ($gdriveFileId) {
                    $dakungFile->gdrive_file_id = $gdriveFileId;
                    $dakungFile->upload_status = 'uploaded';
                    $dakungFile->save();
                    
                    // NOTE: User requested NOT to delete the local file so they have it in both places.
                    // Storage::disk('public')->delete($localPath);
                } else {
                    throw new Exception("File gagal diupload atau ID tidak ditemukan dari GoogleDriveService.");
                }
            } else {
                $dakungFile->upload_status = 'failed';
                $dakungFile->save();
            }

        } catch (\Throwable $e) {
            \Log::error("Failed to upload Dakung file to GDrive: " . $e->getMessage());
            $dakungFile->upload_status = 'failed';
            $dakungFile->save();
        }
    }
}
