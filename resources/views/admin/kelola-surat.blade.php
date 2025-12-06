@extends('layouts.app')

@section('title', 'Kelola Pengajuan Surat')

@section('content')
<div class="container-fluid">
    <h2 class="page-title">Kelola Pengajuan Surat</h2>
    
    <div class="card">
        <div class="card-body">
            <!-- Filter Status -->
            <div class="row mb-4">
                <div class="col-md-12">
                    <div class="btn-group" role="group">
                        <a href="{{ url('/admin/surat') }}" class="btn btn-outline-secondary {{ !request('status') ? 'active' : '' }}">
                            Semua
                        </a>
                        <a href="{{ url('/admin/surat?status=menunggu') }}" class="btn btn-outline-warning {{ request('status') == 'menunggu' ? 'active' : '' }}">
                            Menunggu
                        </a>
                        <a href="{{ url('/admin/surat?status=diproses') }}" class="btn btn-outline-info {{ request('status') == 'diproses' ? 'active' : '' }}">
                            Diproses
                        </a>
                        <a href="{{ url('/admin/surat?status=selesai') }}" class="btn btn-outline-success {{ request('status') == 'selesai' ? 'active' : '' }}">
                            Selesai
                        </a>
                        <a href="{{ url('/admin/surat?status=ditolak') }}" class="btn btn-outline-danger {{ request('status') == 'ditolak' ? 'active' : '' }}">
                            Ditolak
                        </a>
                    </div>
                </div>
            </div>

            <!-- Tabel Surat -->
            @if($surat->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Warga</th>
                            <th>Jenis Surat</th>
                            <th>Tanggal Pengajuan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($surat as $item)
                        <tr>
                            <td>{{ ($surat->currentPage() - 1) * $surat->perPage() + $loop->iteration }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="user-avatar me-2" style="width: 30px; height: 30px; font-size: 0.9rem;">
                                        {{ strtoupper(substr($item->warga->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <strong>{{ $item->warga->name }}</strong><br>
                                        <small class="text-muted">{{ $item->warga->nik }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $item->jenisSurat->nama }}</td>
                            <td>{{ $item->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                @if($item->status == 'menunggu')
                                    <span class="badge bg-warning">Menunggu</span>
                                @elseif($item->status == 'diproses')
                                    <span class="badge bg-info">Diproses</span>
                                @elseif($item->status == 'selesai')
                                    <span class="badge bg-success">Selesai</span>
                                @else
                                    <span class="badge bg-danger">Ditolak</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ url('/admin/surat/' . $item->id) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i> Detail
                                </a>
                                @if($item->status == 'selesai' && $item->file_path)
                                <a href="{{ url('/admin/surat/' . $item->id . '/view') }}" target="_blank" class="btn btn-sm btn-success">
                                    <i class="fas fa-file-pdf"></i> PDF
                                </a>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $surat->links() }}
            </div>
            @else
            <div class="text-center py-5">
                <i class="fas fa-search fa-4x text-muted mb-3"></i>
                <h5>Tidak ada data pengajuan surat</h5>
                <p class="text-muted">
                    @if(request('status'))
                        Tidak ada pengajuan dengan status "{{ request('status') }}"
                    @else
                        Belum ada pengajuan surat yang diterima
                    @endif
                </p>
            </div>
            @endif
        </div>
    </div>
</div>

<style>
.btn-group .btn.active {
    background-color: #1e40af;
    color: white;
    border-color: #1e40af;
}
</style>
@endsection