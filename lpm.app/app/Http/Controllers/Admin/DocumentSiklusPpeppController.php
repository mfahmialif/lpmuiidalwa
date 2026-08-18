<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DocumentSiklusPpepp;
use App\Models\UnitDokument;
use App\Services\GoogleDriveService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

use Yajra\DataTables\Facades\DataTables;

class DocumentSiklusPpeppController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $units = UnitDokument::where('jenis', 'prodi')->get();
        return view('admin.document-siklus-ppepp.index', compact('units'));
    }

    /**
     * Get data for DataTables.
     */
    public function getData(Request $request)
    {
        $query = DocumentSiklusPpepp::query()->orderBy('created_at', 'desc');

        return DataTables::of($query)
            ->addIndexColumn()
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
            ->rawColumns(['file', 'gdrive_link'])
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
            'file' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx|max:10240',
            'unit_dokumen_id' => 'required|exists:units_dokument,id',
        ]);

        try {
            $data = [
                'nama' => $request->nama,
                'no_surat' => $request->no_surat,
                'perihal' => $request->perihal,
                'yang_mengeluarkan' => $request->yang_mengeluarkan,
                'unit_dokument_id' => $request->unit_dokumen_id,
            ];

            if ($request->hasFile('file')) {
                $file = $request->file('file');
                $filename = time() . '_' . $file->getClientOriginalName();
                $destinationPath = public_path('documents/siklus-ppepp');
                if (!file_exists($destinationPath)) {
                    mkdir($destinationPath, 0755, true);
                }
                $file->move($destinationPath, $filename);
                $data['path'] = 'documents/siklus-ppepp/' . $filename;

                // Upload ke Google Drive
                $googleDrive = new GoogleDriveService();
                $fullPath = public_path('documents/siklus-ppepp/' . $filename);
                $mimeType = mime_content_type($fullPath);
                $driveLink = $googleDrive->uploadFileFromPath($fullPath, $filename, $mimeType, 'Siklus PPEPP');
                $data['google_drive_link'] = $driveLink;
            }

            DocumentSiklusPpepp::create($data);

            return response()->json([
                'status' => true,
                'message' => 'Dokumen Siklus PPEPP berhasil ditambahkan.'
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
            'file' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx|max:10240',
            'unit_dokumen_id' => 'required|exists:units_dokument,id',
        ]);

        try {
            $document = DocumentSiklusPpepp::findOrFail($id);

            $data = [
                'nama' => $request->nama,
                'no_surat' => $request->no_surat,
                'unit_dokument_id' => $request->unit_dokumen_id,
            ];

            if ($request->hasFile('file')) {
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
                $destinationPath = public_path('documents/siklus-ppepp');
                if (!file_exists($destinationPath)) {
                    mkdir($destinationPath, 0755, true);
                }
                $file->move($destinationPath, $filename);
                $data['path'] = 'documents/siklus-ppepp/' . $filename;

                // Upload ke Google Drive
                $googleDrive = new GoogleDriveService();
                $fullPath = public_path('documents/siklus-ppepp/' . $filename);
                $mimeType = mime_content_type($fullPath);
                $driveLink = $googleDrive->uploadFileFromPath($fullPath, $filename, $mimeType, 'Siklus PPEPP');
                $data['google_drive_link'] = $driveLink;
            }

            $document->update($data);

            return response()->json([
                'status' => true,
                'message' => 'Dokumen Siklus PPEPP berhasil diperbarui.'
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
            $document = DocumentSiklusPpepp::findOrFail($id);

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
                'message' => 'Dokumen Siklus PPEPP berhasil dihapus.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Gagal menghapus data: ' . $e->getMessage()
            ], 500);
        }
    }
}
