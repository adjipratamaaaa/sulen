@extends('layouts.app')

@section('title', 'Detail Pengajuan Surat')

@section('content')
<div class="container-fluid">
    <h2 class="page-title">Detail Pengajuan Surat</h2>
    
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">{{ $surat->jenisSurat->nama }}</h5>
            <div>
                @if($surat->status != 'selesai')
                <a href="{{ url('/admin/surat/' . $surat->id . '/pdf') }}" class="btn btn-warning me-2">
                    <i class="fas fa-file-pdf me-1"></i> Generate PDF
                </a>
                @endif
                <a href="{{ url('/admin/surat') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
            </div>
        </div>
        <div class="card-body">
            <!-- Informasi Warga dan Surat -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="card mb-3">
                        <div class="card-header bg-light">
                            <h6 class="mb-0"><i class="fas fa-user me-2"></i>Informasi Warga</h6>
                        </div>
                        <div class="card-body">
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <th width="40%">Nama</th>
                                    <td>{{ $surat->warga->name }}</td>
                                </tr>
                                <tr>
                                    <th>NIK</th>
                                    <td>{{ $surat->warga->nik }}</td>
                                </tr>
                                <tr>
                                    <th>Email</th>
                                    <td>{{ $surat->warga->email }}</td>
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
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card mb-3">
                        <div class="card-header bg-light">
                            <h6 class="mb-0"><i class="fas fa-file-alt me-2"></i>Informasi Surat</h6>
                        </div>
                        <div class="card-body">
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <th width="40%">Status</th>
                                    <td>
                                        @if($surat->status == 'menunggu')
                                            <span class="badge bg-warning">Menunggu</span>
                                        @elseif($surat->status == 'diproses')
                                            <span class="badge bg-info">Diproses</span>
                                        @elseif($surat->status == 'selesai')
                                            <span class="badge bg-success">Selesai</span>
                                        @else
                                            <span class="badge bg-danger">Ditolak</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Tanggal Pengajuan</th>
                                    <td>{{ $surat->created_at->format('d F Y H:i') }}</td>
                                </tr>
                                @if($surat->nomor_surat)
                                <tr>
                                    <th>Nomor Surat</th>
                                    <td><strong>{{ $surat->nomor_surat }}</strong></td>
                                </tr>
                                @endif
                                @if($surat->tanggal_surat)
                                <tr>
                                    <th>Tanggal Surat</th>
                                    <td>{{ $surat->tanggal_surat->format('d F Y') }}</td>
                                </tr>
                                @endif
                                @if($surat->catatan_admin)
                                <tr>
                                    <th>Catatan</th>
                                    <td>{{ $surat->catatan_admin }}</td>
                                </tr>
                                @endif
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Data Form Pengajuan -->
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h6 class="mb-0"><i class="fas fa-edit me-2"></i>Data Pengajuan</h6>
                </div>
                <div class="card-body">
                    @if(is_array($surat->data_form) && count($surat->data_form) > 0)
                    <div class="table-responsive">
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
                    @else
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Tidak ada data pengajuan yang tersedia.
                    </div>
                    @endif
                </div>
            </div>

            <!-- Form Update Status -->
            <div class="card">
                <div class="card-header bg-light">
                    <h6 class="mb-0"><i class="fas fa-cogs me-2"></i>Update Status Surat</h6>
                </div>
                <div class="card-body">
                    <form action="{{ url('/admin/surat/' . $surat->id . '/status') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select name="status" id="status" class="form-select" required>
                                    <option value="menunggu" {{ $surat->status == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                                    <option value="diproses" {{ $surat->status == 'diproses' ? 'selected' : '' }}>Diproses</option>
                                    <option value="selesai" {{ $surat->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                    <option value="ditolak" {{ $surat->status == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="catatan_admin" class="form-label">Catatan Admin</label>
                                <textarea name="catatan_admin" id="catatan_admin" class="form-control" rows="3" 
                                    placeholder="Berikan catatan jika perlu...">{{ $surat->catatan_admin }}</textarea>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> Update Status
                        </button>
                    </form>
                </div>
            </div>

            <!-- File PDF -->
            @if($surat->status == 'selesai' && $surat->file_path)
            <div class="alert alert-success mt-4">
                <h6><i class="fas fa-file-pdf me-2"></i>Surat Telah Digenerate</h6>
                <p class="mb-3">Surat telah selesai dibuat dalam format PDF. Anda dapat melihat atau mendownloadnya.</p>
                <div class="d-flex gap-2">
                    <a href="{{ url('/admin/surat/' . $surat->id . '/view') }}" target="_blank" class="btn btn-success">
                        <i class="fas fa-eye me-1"></i> Lihat PDF
                    </a>
                    <a href="{{ url('/admin/surat/' . $surat->id . '/pdf') }}" class="btn btn-warning">
                        <i class="fas fa-redo me-1"></i> Generate Ulang
                    </a>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto update status preview
    const statusSelect = document.getElementById('status');
    const statusPreview = document.querySelector('.badge');
    
    statusSelect.addEventListener('change', function() {
        const status = this.value;
        const statusMap = {
            'menunggu': { class: 'bg-warning', text: 'Menunggu' },
            'diproses': { class: 'bg-info', text: 'Diproses' },
            'selesai': { class: 'bg-success', text: 'Selesai' },
            'ditolak': { class: 'bg-danger', text: 'Ditolak' }
        };
        
        if (statusMap[status]) {
            statusPreview.className = 'badge ' + statusMap[status].class;
            statusPreview.textContent = statusMap[status].text;
        }
    });
});
</script>
@endsection