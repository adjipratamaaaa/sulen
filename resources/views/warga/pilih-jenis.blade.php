@extends('layouts.app')

@section('title', 'Pilih Jenis Surat')

@section('content')
<div class="container-fluid">
    <h2 class="page-title">Pilih Jenis Surat</h2>
    <p class="text-muted">Pilih jenis surat yang ingin Anda ajukan</p>
    
    @if($jenisSurat->count() > 0)
    <div class="row">
        @foreach($jenisSurat as $jenis)
        <div class="col-md-4 mb-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-primary rounded-circle p-3 me-3">
                            <i class="fas fa-file-alt text-white"></i>
                        </div>
                        <h5 class="card-title mb-0">{{ $jenis->nama }}</h5>
                    </div>
                    <p class="card-text text-muted">
                        Ajukan surat {{ $jenis->nama }} untuk keperluan administratif.
                        Pastikan data yang Anda berikan sesuai dengan dokumen yang valid.
                    </p>
                </div>
                <div class="card-footer bg-transparent border-top-0">
                    <a href="{{ url('/warga/ajuan/' . $jenis->id . '/form') }}" class="btn btn-primary w-100">
                        <i class="fas fa-paper-plane me-1"></i> Ajukan Surat Ini
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="text-center py-5">
        <i class="fas fa-file-alt fa-4x text-muted mb-3"></i>
        <h5 class="text-muted mb-3">Tidak ada jenis surat yang tersedia</h5>
        <p class="text-muted">Silakan hubungi administrator sistem</p>
    </div>
    @endif
    
    <div class="text-center mt-4">
        <a href="{{ url('/warga/dashboard') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i> Kembali ke Dashboard
        </a>
    </div>
</div>
@endsection