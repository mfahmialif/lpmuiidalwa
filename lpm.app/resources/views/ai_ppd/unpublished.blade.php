@extends('layouts.home.template')
@section('title', 'Tidak Tersedia - Asesmen Cerdas CPL PAI')
@section('content')
<div style="height: 70px"></div>
<div class="page-content mt-100" style="margin-bottom: 120px">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 text-center">
                <div class="card border-0 shadow-sm radius18 p-5">
                    <i class="bi bi-lock fs-1 text-warning mb-3"></i>
                    <h2 class="fw-bold mb-2">Halaman Sedang Dalam Pembaruan</h2>
                    <p class="text-muted mb-4">
                        Data dashboard <strong>{{ $settings['heading'] ?? 'Asesmen Cerdas CPL PAI' }}</strong> saat ini sedang dinonaktifkan sementara oleh pengelola LPM UII Dalwa.
                    </p>
                    <a href="{{ route('root.index') }}" class="btn btn-primary px-4">Kembali ke Beranda</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
