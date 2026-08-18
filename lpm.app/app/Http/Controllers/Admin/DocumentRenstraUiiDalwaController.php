<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DocumentRenstraUiiDalwa;
use App\Models\UnitDokument;
use App\Models\Prodi;
use App\Services\GoogleDriveService;
use Illuminate\Http\Request;

use Yajra\DataTables\Facades\DataTables;

class DocumentRenstraUiiDalwaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
         $units = UnitDokument::whereIn('jenis', ['Fakultas', 'Pasca Sarjana'])->orderBy('nama')->get();
        $prodis = Prodi::orderBy('nama')->get();
        return view('admin.document-renstra-uii-dalwa.index', compact('units', 'prodis'));
    }

    /**
     * Get data for DataTables.
     */
    public function getData(Request $request)
    {
        $query = DocumentRenstraUiiDalwa::with(['unit', 'prodi'])->orderBy('created_at', 'desc');

        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('unit_nama', function ($row) {
                return $row->unit ? $row->unit->nama : '<span class="badge bg-secondary">-</span>';
            })
            ->addColumn('prodi_nama', function ($row) {
                return $row->prodi ? $row->prodi->nama : '<span class="badge bg-secondary">-</span>';
            })
            ->addColumn('file', function ($row) {
                if ($row->path) {
                    return '<a href="' . asset($row->path) . '" target="_blank" class="btn btn-sm btn-primary"><i class="ti ti-download"></i> Download</a>';
                }
                return '<span class="badge bg-secondary">No File</span>';
            })
            ->addColumn('gdrive_link', function ($row) {
                if ($row->google_drive_link) {
                    return '<a href="' . $row->google_drive_link . '" target="_blank" class="btn btn-sm btn-success"><i class="ti ti-brand-google-drive"></i> Google Drive</a>';
                }
                return '<span class="badge bg-secondary">-</span>';
            })
            ->rawColumns(['file', 'unit_nama', 'prodi_nama', 'gdrive_link'])
            ->make(true);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'no_surat' => 'nullable|string|max:255',
            'perihal' => 'nullable|string|max:255',
            'yang_mengeluarkan' => 'nullable|string|max:255',
            'unit_id' => 'nullable',
            'prodi_id' => 'nullable|exists:prodis,id',
            'file' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx|max:10240', // Max 10MB
        ]);

        try {
            $data = [
                'nama' => $request->nama,
                'no_surat' => $request->no_surat,
                'perihal' => $request->perihal,
                'yang_mengeluarkan' => $request->yang_mengeluarkan,
                'unit_id' => $request->unit_id,
                'prodi_id' => $request->prodi_id,
            ];

            // Handle file upload
            if ($request->hasFile('file')) {
                $file = $request->file('file');
                $filename = time() . '_' . $file->getClientOriginalName();
                $destinationPath = public_path('documents/renstra-uii-dalwa');
                if (!file_exists($destinationPath)) {
                    mkdir($destinationPath, 0755, true);
                }
                $file->move($destinationPath, $filename);
                $data['path'] = 'documents/renstra-uii-dalwa/' . $filename;

                // Upload ke Google Drive
                $googleDrive = new GoogleDriveService();
                $fullPath = public_path('documents/renstra-uii-dalwa/' . $filename);
                $mimeType = mime_content_type($fullPath);
                $driveLink = $googleDrive->uploadFileFromPath($fullPath, $filename, $mimeType, 'Renstra UII Dalwa');
                $data['google_drive_link'] = $driveLink;
            }

            DocumentRenstraUiiDalwa::create($data);

            return response()->json([
                'status' => true,
                'message' => 'Dokumen Renstra UII Dalwa berhasil ditambahkan.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Gagal menyimpan data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'no_surat' => 'nullable|string|max:255',
            'perihal' => 'nullable|string|max:255',
            'yang_mengeluarkan' => 'nullable|string|max:255',
            'unit_id' => 'nullable',
            'prodi_id' => 'nullable|exists:prodis,id',
            'file' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx|max:10240', // Max 10MB
        ]);

        try {
            $document = DocumentRenstraUiiDalwa::findOrFail($id);

            $data = [
                'nama' => $request->nama,
                'no_surat' => $request->no_surat,
                'perihal' => $request->perihal,
                'yang_mengeluarkan' => $request->yang_mengeluarkan,
                'unit_id' => $request->unit_id,
                'prodi_id' => $request->prodi_id,
            ];

            // Handle file upload
            if ($request->hasFile('file')) {
                // Delete old file if exists
                if ($document->path && file_exists(public_path($document->path))) {
                    unlink(public_path($document->path));
                }

                // Hapus file lama dari Google Drive
                if ($document->google_drive_link) {
                    $googleDrive = new GoogleDriveService();
                    $googleDrive->deleteFile($document->google_drive_link);
                }

                $file = $request->file('file');
                $filename = time() . '_' . $file->getClientOriginalName();
                $destinationPath = public_path('documents/renstra-uii-dalwa');
                if (!file_exists($destinationPath)) {
                    mkdir($destinationPath, 0755, true);
                }
                $file->move($destinationPath, $filename);
                $data['path'] = 'documents/renstra-uii-dalwa/' . $filename;

                // Upload ke Google Drive
                $googleDrive = new GoogleDriveService();
                $fullPath = public_path('documents/renstra-uii-dalwa/' . $filename);
                $mimeType = mime_content_type($fullPath);
                $driveLink = $googleDrive->uploadFileFromPath($fullPath, $filename, $mimeType, 'Renstra UII Dalwa');
                $data['google_drive_link'] = $driveLink;
            }

            $document->update($data);

            return response()->json([
                'status' => true,
                'message' => 'Dokumen Renstra UII Dalwa berhasil diperbarui.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Gagal memperbarui data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $document = DocumentRenstraUiiDalwa::findOrFail($id);

            // Delete file if exists
            if ($document->path && file_exists(public_path($document->path))) {
                unlink(public_path($document->path));
            }

            // Hapus file dari Google Drive
            if ($document->google_drive_link) {
                $googleDrive = new GoogleDriveService();
                $googleDrive->deleteFile($document->google_drive_link);
            }

            $document->delete();

            return response()->json([
                'status' => true,
                'message' => 'Dokumen Renstra UII Dalwa berhasil dihapus.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Gagal menghapus data: ' . $e->getMessage()
            ], 500);
        }
    }
}
