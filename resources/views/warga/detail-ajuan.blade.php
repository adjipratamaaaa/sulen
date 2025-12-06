@extends('layouts.app')

@section('title', 'Detail Pengajuan Surat')

@section('content')
<div class="container-fluid">
    <h2 class="page-title">Detail Pengajuan Surat</h2>
    
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">{{ $surat->jenisSurat->nama }}</h5>
            <span class="badge bg-{{ 
                $surat->status == 'menunggu' ? 'warning' : 
                ($surat->status == 'diproses' ? 'info' : 
                ($surat->status == 'selesai' ? 'success' : 'danger')) 
            }}">
                {{ ucfirst($surat->status) }}
            </span>
        </div>
        <div class="card-body">
            <!-- Timeline Status -->
            <div class="mb-5">
                <h6 class="mb-3">Status Pengajuan:</h6>
                <div class="timeline">
                    <div class="timeline-item {{ $surat->status == 'menunggu' || $surat->status == 'diproses' || $surat->status == 'selesai' ? 'completed' : '' }}">
                        <div class="timeline-marker"></div>
                        <div class="timeline-content">
                            <h6>Diajukan</h6>
                            <p class="text-muted">{{ $surat->created_at->format('d F Y H:i') }}</p>
                        </div>
                    </div>
                    <div class="timeline-item {{ $surat->status == 'diproses' || $surat->status == 'selesai' ? 'completed' : ($surat->status == 'ditolak' ? 'cancelled' : '') }}">
                        <div class="timeline-marker"></div>
                        <div class="timeline-content">
                            <h6>Diproses</h6>
                            <p class="text-muted">
                                @if($surat->status == 'menunggu')
                                    Menunggu diproses admin
                                @else
                                    Sedang diproses oleh admin
                                @endif
                            </p>
                        </div>
                    </div>
                    <div class="timeline-item {{ $surat->status == 'selesai' ? 'completed' : ($surat->status == 'ditolak' ? 'cancelled' : '') }}">
                        <div class="timeline-marker"></div>
                        <div class="timeline-content">
                            <h6>Selesai</h6>
                            <p class="text-muted">
                                @if($surat->status == 'selesai')
                                    Pengajuan telah selesai
                                @elseif($surat->status == 'ditolak')
                                    Pengajuan ditolak
                                @else
                                    Menunggu penyelesaian
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Informasi Surat -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <h6>Informasi Pengaju:</h6>
                    <table class="table table-sm">
                        <tr>
                            <th width="40%">Nama</th>
                            <td>{{ $surat->warga->name }}</td>
                        </tr>
                        <tr>
                            <th>NIK</th>
                            <td>{{ $surat->warga->nik }}</td>
                        </tr>
                        <tr>
                            <th>Alamat</th>
                            <td>{{ $surat->warga->alamat }}</td>
                        </tr>
                        <tr>
                            <th>No. Telepon</th>
                            <td>{{ $surat->warga->no_telepon }}</td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <h6>Informasi Pengajuan:</h6>
                    <table class="table table-sm">
                        <tr>
                            <th width="40%">Jenis Surat</th>
                            <td>{{ $surat->jenisSurat->nama }}</td>
                        </tr>
                        <tr>
                            <th>Tanggal Pengajuan</th>
                            <td>{{ $surat->created_at->format('d F Y H:i') }}</td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                <span class="badge bg-{{ 
                                    $surat->status == 'menunggu' ? 'warning' : 
                                    ($surat->status == 'diproses' ? 'info' : 
                                    ($surat->status == 'selesai' ? 'success' : 'danger')) 
                                }}">
                                    {{ ucfirst($surat->status) }}
                                </span>
                            </td>
                        </tr>
                        @if($surat->nomor_surat)
                        <tr>
                            <th>Nomor Surat</th>
                            <td>{{ $surat->nomor_surat }}</td>
                        </tr>
                        @endif
                    </table>
                </div>
            </div>

            <!-- Data Form -->
            <h6 class="mb-3">Data Pengajuan:</h6>
            <div class="table-responsive mb-4">
                <table class="table table-bordered">
                    <tbody>
                        @foreach($surat->data_form as $key => $value)
                        <tr>
                            <th width="30%">{{ ucwords(str_replace('_', ' ', $key)) }}</th>
                            <td>{{ $value }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Catatan Admin -->
            @if($surat->catatan_admin)
            <div class="alert alert-info">
                <h6><i class="fas fa-comment-alt me-2"></i>Catatan dari Admin:</h6>
                <p class="mb-0">{{ $surat->catatan_admin }}</p>
            </div>
            @endif

            <!-- Tombol Download PDF -->
           <!-- Di bagian tombol Download PDF -->
@if($surat->status == 'selesai')
    <a href="{{ url('/warga/ajuan/' . $surat->id . '/download-pdf') }}" target="_blank" class="btn btn-success">
        <i class="fas fa-download me-1"></i> Download Surat PDF
    </a>
@endif

            <!-- Tombol Kembali -->
            <div class="text-center mt-4">
                <a href="{{ url('/warga/dashboard') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>
</div>

<style>
.timeline {
    position: relative;
    padding-left: 30px;
}
.timeline::before {
    content: '';
    position: absolute;
    left: 10px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #dee2e6;
}
.timeline-item {
    position: relative;
    margin-bottom: 30px;
}
.timeline-item.completed .timeline-marker {
    background: #10b981;
    border-color: #10b981;
}
.timeline-item.cancelled .timeline-marker {
    background: #ef4444;
    border-color: #ef4444;
}
.timeline-marker {
    position: absolute;
    left: -30px;
    width: 20px;
    height: 20px;
    border-radius: 50%;
    background: #fff;
    border: 2px solid #dee2e6;
    z-index: 1;
}
.timeline-content {
    margin-left: 10px;
}
</style>
@endsection