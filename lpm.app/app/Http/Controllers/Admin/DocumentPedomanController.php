<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DocumentPedoman;
use App\Models\UnitDokument;
use App\Services\GoogleDriveService;
use Illuminate\Http\Request;

use Yajra\DataTables\Facades\DataTables;

class DocumentPedomanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $units = UnitDokument::whereIn('jenis', ['Fakultas', 'Universitas', 'Pasca Sarjana'])->orderBy('nama')->get();
        return view('admin.document-pedoman.index', compact('units'));
    }

    /**
     * Get data for DataTables.
     */
    public function getData(Request $request)
    {
        $query = DocumentPedoman::with('unit')->orderBy('created_at', 'desc');

        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('file', function ($row) {
                if ($row->path) {
                    return '<a href="' . asset($row->path) . '" target="_blank" class="btn btn-sm btn-primary"><i class="ti ti-download"></i> Download</a>';
                }
                return '<span class="badge bg-secondary">No File</span>';
            })
            ->addColumn('unit_nama', function ($row) {
                return $row->unit ? $row->unit->nama : '<span class="badge bg-secondary">-</span>';
            })
            ->addColumn('gdrive_link', function ($row) {
                if ($row->google_drive_link) {
                    return '<a href="' . $row->google_drive_link . '" target="_blank" class="btn btn-sm btn-success"><i class="ti ti-brand-google-drive"></i> Google Drive</a>';
                }
                return '<span class="badge bg-secondary">-</span>';
            })
            ->rawColumns(['file', 'unit_nama', 'gdrive_link'])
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
            'unit_dokument_id' => 'required|exists:units_dokument,id',
            'file' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx|max:10240', // Max 10MB
        ]);

        try {
            $data = [
                'nama' => $request->nama,
                'no_surat' => $request->no_surat,
                'perihal' => $request->perihal,
                'yang_mengeluarkan' => $request->yang_mengeluarkan,
                'unit_dokument_id' => $request->unit_dokument_id,
                'status' => 'acc',
            ];

            // Handle file upload
            if ($request->hasFile('file')) {
                $file = $request->file('file');
                $filename = time() . '_' . $file->getClientOriginalName();
                $destinationPath = public_path('documents/pedoman');
                if (!file_exists($destinationPath)) {
                    mkdir($destinationPath, 0755, true);
                }
                $file->move($destinationPath, $filename);
                $data['path'] = 'documents/pedoman/' . $filename;

                // Upload ke Google Drive
                $googleDrive = new GoogleDriveService();
                $fullPath = public_path('documents/pedoman/' . $filename);
                $mimeType = mime_content_type($fullPath);
                $driveLink = $googleDrive->uploadFileFromPath($fullPath, $filename, $mimeType, 'Pedoman');
                $data['google_drive_link'] = $driveLink;
            }

            DocumentPedoman::create($data);

            return response()->json([
                'status' => true,
                'message' => 'Dokumen Pedoman berhasil ditambahkan.'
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
            'unit_dokument_id' => 'required|exists:units_dokument,id',
            'file' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx|max:10240', // Max 10MB
        ]);

        try {
            $document = DocumentPedoman::findOrFail($id);

            $data = [
                'nama' => $request->nama,
                'no_surat' => $request->no_surat,
                'perihal' => $request->perihal,
                'yang_mengeluarkan' => $request->yang_mengeluarkan,
                'unit_dokument_id' => $request->unit_dokument_id,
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
                $destinationPath = public_path('documents/pedoman');
                if (!file_exists($destinationPath)) {
                    mkdir($destinationPath, 0755, true);
                }
                $file->move($destinationPath, $filename);
                $data['path'] = 'documents/pedoman/' . $filename;

                // Upload ke Google Drive
                $googleDrive = new GoogleDriveService();
                $fullPath = public_path('documents/pedoman/' . $filename);
                $mimeType = mime_content_type($fullPath);
                $driveLink = $googleDrive->uploadFileFromPath($fullPath, $filename, $mimeType, 'Pedoman');
                $data['google_drive_link'] = $driveLink;
            }

            $document->update($data);

            return response()->json([
                'status' => true,
                'message' => 'Dokumen Pedoman berhasil diperbarui.'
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
            $document = DocumentPedoman::findOrFail($id);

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
                'message' => 'Dokumen Pedoman berhasil dihapus.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Gagal menghapus data: ' . $e->getMessage()
            ], 500);
        }
    }
}
