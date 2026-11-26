<?php

namespace App\Http\Controllers;

use App\Services\AiPpdService;
use Illuminate\Support\Facades\Auth;

class AiPpdController extends Controller
{
    public function index(AiPpdService $service)
    {
        $raw = $service->loadData();
        [$data, $summary] = $service->prepareForDisplay($raw);
        $settings = $data['settings'];

        $isAdminPreview = Auth::check() && in_array(Auth::user()->role ?? '', ['admin', 'lpm'], true);
        if (empty($settings['is_published']) && !$isAdminPreview) {
            return view('ai_ppd.unpublished', compact('settings'));
        }

        return view('ai_ppd.index', compact('data', 'summary', 'settings', 'isAdminPreview'));
    }

    /**
     * Endpoint API JSON sebagai satu sumber data backend untuk halaman /ai-ppd.
     */
    public function data(AiPpdService $service)
    {
        $raw = $service->loadData();
        [$data, $summary] = $service->prepareForDisplay($raw);
        $settings = $data['settings'];

        $isAdminPreview = Auth::check() && in_array(Auth::user()->role ?? '', ['admin', 'lpm'], true);
        if (empty($settings['is_published']) && !$isAdminPreview) {
            return response()->json(['message' => 'Halaman sedang dinonaktifkan.'], 403);
        }

        $hasil = $data['hasil'];
        if (empty($settings['show_mahasiswa'])) {
            $hasil['Hasil_Mahasiswa'] = [];
            $hasil['Rek_Mahasiswa'] = [];
        }

        return response()->json([
            'settings' => $settings,
            'summary' => $summary,
            'hasil' => $hasil,
        ]);
    }
}
