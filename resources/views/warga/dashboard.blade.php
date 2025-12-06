@extends('layouts.app')

@section('title', 'Dashboard Warga')

@section('content')
<div class="content-card">
    <div class="content-card-header">
        <h4>Dashboard Warga</h4>
        <a href="{{ url('/warga/ajuan') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i> Ajukan Surat Baru
        </a>
    </div>
    
    <!-- Stats Cards -->
    <div class="stats-container">
        <div class="stat-card menunggu">
            <div class="stat-info">
                <h3>{{ $counts['menunggu'] }}</h3>
                <p>Menunggu</p>
            </div>
            <div class="stat-icon">
                <i class="fas fa-clock"></i>
            </div>
        </div>
        
        <div class="stat-card diproses">
            <div class="stat-info">
                <h3>{{ $counts['diproses'] }}</h3>
                <p>Diproses</p>
            </div>
            <div class="stat-icon">
                <i class="fas fa-cogs"></i>
            </div>
        </div>
        
        <div class="stat-card selesai">
            <div class="stat-info">
                <h3>{{ $counts['selesai'] }}</h3>
                <p>Selesai</p>
            </div>
            <div class="stat-icon">
                <i class="fas fa-check-circle"></i>
            </div>
        </div>
        
        <div class="stat-card ditolak">
            <div class="stat-info">
                <h3>{{ $counts['ditolak'] }}</h3>
                <p>Ditolak</p>
            </div>
            <div class="stat-icon">
                <i class="fas fa-times-circle"></i>
            </div>
        </div>
    </div>
</div>

<!-- User Information -->
<div class="content-card">
    <div class="content-card-header">
        <h4><i class="fas fa-user me-2"></i>Informasi Pengguna</h4>
    </div>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label text-muted">Nama Lengkap</label>
            <p class="fw-bold">{{ $user->name }}</p>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label text-muted">NIK</label>
            <p class="fw-bold">{{ $user->nik }}</p>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label text-muted">Email</label>
            <p class="fw-bold">{{ $user->email }}</p>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label text-muted">No. Telepon</label>
            <p class="fw-bold">{{ $user->no_telepon }}</p>
        </div>
        <div class="col-12 mb-3">
            <label class="form-label text-muted">Alamat</label>
            <p class="fw-bold">{{ $user->alamat }}</p>
        </div>
    </div>
</div>

<!-- History Table -->
<div class="content-card">
    <div class="content-card-header">
        <h4><i class="fas fa-history me-2"></i>Riwayat Pengajuan Surat</h4>
    </div>
    
    @if($surat->count() > 0)
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Jenis Surat</th>
                    <th>Tanggal Pengajuan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($surat as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->jenisSurat->nama }}</td>
                    <td>{{ $item->created_at->format('d/m/Y H:i') }}</td>
                    <td>
                        @if($item->status == 'menunggu')
                            <span class="badge badge-warning">Menunggu</span>
                        @elseif($item->status == 'diproses')
                            <span class="badge badge-info">Diproses</span>
                        @elseif($item->status == 'selesai')
                            <span class="badge badge-success">Selesai</span>
                        @else
                            <span class="badge badge-danger">Ditolak</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ url('/warga/ajuan/' . $item->id . '/detail') }}" class="btn btn-sm btn-info">
                            <i class="fas fa-eye"></i>
                        </a>
                        <!-- Di dalam tabel, ubah bagian tombol PDF -->
@if($item->status == 'selesai')
    <a href="{{ url('/warga/ajuan/' . $item->id . '/download-pdf') }}" target="_blank" class="btn btn-sm btn-success">
        <i class="fas fa-download"></i> PDF
    </a>
@endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <div class="text-center py-5">
        <i class="fas fa-file-alt fa-4x text-muted mb-4"></i>
        <h5 class="text-muted mb-3">Belum ada pengajuan surat</h5>
        <p class="text-muted mb-4">Mulai ajukan surat pertama Anda untuk mengajukan keperluan administratif</p>
        <a href="{{ url('/warga/ajuan') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i> Ajukan Surat Pertama
        </a>
    </div>
    @endif
</div>
@endsection