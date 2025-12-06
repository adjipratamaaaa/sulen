@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="container-fluid">
    <h2 class="page-title">Dashboard Admin</h2>
    
    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="stat-card bg-primary">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-2">Total Warga</h5>
                        <h2 class="mb-0">{{ $totalWarga }}</h2>
                    </div>
                    <i class="fas fa-users fa-3x opacity-50"></i>
                </div>
                <p class="mb-0 mt-2">Jumlah warga terdaftar</p>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6">
            <div class="stat-card bg-info">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-2">Total Surat</h5>
                        <h2 class="mb-0">{{ $totalSurat }}</h2>
                    </div>
                    <i class="fas fa-file-alt fa-3x opacity-50"></i>
                </div>
                <p class="mb-0 mt-2">Total pengajuan surat</p>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6">
            <div class="stat-card bg-menunggu">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-2">Menunggu</h5>
                        <h2 class="mb-0">{{ $counts['menunggu'] }}</h2>
                    </div>
                    <i class="fas fa-clock fa-3x opacity-50"></i>
                </div>
                <p class="mb-0 mt-2">Pengajuan menunggu</p>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6">
            <div class="stat-card bg-diproses">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-2">Diproses</h5>
                        <h2 class="mb-0">{{ $counts['diproses'] }}</h2>
                    </div>
                    <i class="fas fa-cogs fa-3x opacity-50"></i>
                </div>
                <p class="mb-0 mt-2">Sedang diproses</p>
            </div>
        </div>
    </div>

    <!-- Tabel Pengajuan Terbaru -->
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-history me-2"></i>Pengajuan Terbaru</h5>
                    <a href="{{ url('/admin/surat') }}" class="btn btn-primary">
                        <i class="fas fa-list me-1"></i> Lihat Semua
                    </a>
                </div>
                <div class="card-body">
                    @if($surat->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Warga</th>
                                    <th>Jenis Surat</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($surat as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->warga->name }}</td>
                                    <td>{{ $item->jenisSurat->nama }}</td>
                                    <td>{{ $item->created_at->format('d/m/Y H:i') }}</td>
                                    <td>
                                        @php
                                            $statusColors = [
                                                'menunggu' => 'warning',
                                                'diproses' => 'info',
                                                'selesai' => 'success',
                                                'ditolak' => 'danger'
                                            ];
                                            $statusText = [
                                                'menunggu' => 'Menunggu',
                                                'diproses' => 'Diproses',
                                                'selesai' => 'Selesai',
                                                'ditolak' => 'Ditolak'
                                            ];
                                        @endphp
                                        <span class="badge bg-{{ $statusColors[$item->status] }}">
                                            {{ $statusText[$item->status] }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ url('/admin/surat/' . $item->id) }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i> Detail
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="text-center py-5">
                        <i class="fas fa-file-alt fa-4x text-muted mb-3"></i>
                        <h5>Belum ada pengajuan surat</h5>
                        <p class="text-muted">Tidak ada pengajuan terbaru</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection