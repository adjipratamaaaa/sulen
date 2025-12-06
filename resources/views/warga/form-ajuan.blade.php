@extends('layouts.app')

@section('title', 'Form Pengajuan Surat')

@section('content')
<div class="container-fluid">
    <h2 class="page-title">Form Pengajuan {{ $jenisSurat->nama }}</h2>
    
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-edit me-2"></i>Isi Formulir Pengajuan</h5>
        </div>
        <div class="card-body">
            <form action="{{ url('/warga/ajuan/' . $jenisSurat->id . '/store') }}" method="POST">
                @csrf
                
                <!-- Info Pengguna -->
                <div class="alert alert-info mb-4">
                    <h6><i class="fas fa-info-circle me-2"></i>Informasi Anda:</h6>
                    <div class="row">
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Nama:</strong> {{ auth()->user()->name }}</p>
                            <p class="mb-1"><strong>NIK:</strong> {{ auth()->user()->nik }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Alamat:</strong> {{ auth()->user()->alamat }}</p>
                            <p class="mb-0"><strong>No. Telepon:</strong> {{ auth()->user()->no_telepon }}</p>
                        </div>
                    </div>
                </div>

                <!-- Data Pribadi (Required untuk semua jenis surat) -->
                <div class="card bg-light mb-4">
                    <div class="card-body">
                        <h6 class="mb-3"><i class="fas fa-user me-2"></i>Data Pribadi</h6>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="tempat_lahir" class="form-label">Tempat Lahir <span class="text-danger">*</span></label>
                                <input 
                                    type="text" 
                                    name="tempat_lahir" 
                                    id="tempat_lahir" 
                                    class="form-control"
                                    required
                                    value="{{ old('tempat_lahir') }}"
                                    placeholder="Contoh: Wonosobo"
                                >
                                @error('tempat_lahir')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="tanggal_lahir" class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
                                <input 
                                    type="date" 
                                    name="tanggal_lahir" 
                                    id="tanggal_lahir" 
                                    class="form-control"
                                    required
                                    value="{{ old('tanggal_lahir') }}"
                                    max="{{ date('Y-m-d') }}"
                                >
                                @error('tanggal_lahir')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="jenis_kelamin" class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                                <select name="jenis_kelamin" id="jenis_kelamin" class="form-select" required>
                                    <option value="">-- Pilih Jenis Kelamin --</option>
                                    <option value="Laki-laki" {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="Perempuan" {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                                @error('jenis_kelamin')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="agama" class="form-label">Agama <span class="text-danger">*</span></label>
                                <select name="agama" id="agama" class="form-select" required>
                                    <option value="">-- Pilih Agama --</option>
                                    <option value="Islam" {{ old('agama') == 'Islam' ? 'selected' : '' }}>Islam</option>
                                    <option value="Kristen" {{ old('agama') == 'Kristen' ? 'selected' : '' }}>Kristen</option>
                                    <option value="Katolik" {{ old('agama') == 'Katolik' ? 'selected' : '' }}>Katolik</option>
                                    <option value="Hindu" {{ old('agama') == 'Hindu' ? 'selected' : '' }}>Hindu</option>
                                    <option value="Buddha" {{ old('agama') == 'Buddha' ? 'selected' : '' }}>Buddha</option>
                                    <option value="Konghucu" {{ old('agama') == 'Konghucu' ? 'selected' : '' }}>Konghucu</option>
                                </select>
                                @error('agama')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="status_perkawinan" class="form-label">Status Perkawinan <span class="text-danger">*</span></label>
                                <select name="status_perkawinan" id="status_perkawinan" class="form-select" required>
                                    <option value="">-- Pilih Status --</option>
                                    <option value="Belum Kawin" {{ old('status_perkawinan') == 'Belum Kawin' ? 'selected' : '' }}>Belum Kawin</option>
                                    <option value="Kawin" {{ old('status_perkawinan') == 'Kawin' ? 'selected' : '' }}>Kawin</option>
                                    <option value="Cerai Hidup" {{ old('status_perkawinan') == 'Cerai Hidup' ? 'selected' : '' }}>Cerai Hidup</option>
                                    <option value="Cerai Mati" {{ old('status_perkawinan') == 'Cerai Mati' ? 'selected' : '' }}>Cerai Mati</option>
                                </select>
                                @error('status_perkawinan')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="pekerjaan" class="form-label">Pekerjaan <span class="text-danger">*</span></label>
                                <input 
                                    type="text" 
                                    name="pekerjaan" 
                                    id="pekerjaan" 
                                    class="form-control"
                                    required
                                    value="{{ old('pekerjaan') }}"
                                    placeholder="Contoh: Wiraswasta, PNS, Petani"
                                >
                                @error('pekerjaan')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Form Fields Dinamis (Sesuai Jenis Surat) -->
                @if(is_array($formFields) && count($formFields) > 0)
                    <div class="card mb-4">
                        <div class="card-body">
                            <h6 class="mb-3"><i class="fas fa-file-alt me-2"></i>Informasi Tambahan untuk {{ $jenisSurat->nama }}</h6>
                            @foreach($formFields as $field)
                            <div class="mb-3">
                                <label for="{{ $field['name'] }}" class="form-label">
                                    {{ $field['label'] }}
                                    @if($field['required'] ?? false)
                                    <span class="text-danger">*</span>
                                    @endif
                                </label>
                                
                                @if($field['type'] == 'textarea')
                                <textarea 
                                    name="{{ $field['name'] }}" 
                                    id="{{ $field['name'] }}" 
                                    class="form-control" 
                                    rows="4"
                                    {{ $field['required'] ?? false ? 'required' : '' }}
                                    placeholder="Masukkan {{ strtolower($field['label']) }}"
                                >{{ old($field['name']) }}</textarea>
                                @elseif($field['type'] == 'date')
                                <input 
                                    type="date" 
                                    name="{{ $field['name'] }}" 
                                    id="{{ $field['name'] }}" 
                                    class="form-control"
                                    {{ $field['required'] ?? false ? 'required' : '' }}
                                    value="{{ old($field['name']) }}"
                                >
                                @elseif($field['type'] == 'number')
                                <input 
                                    type="number" 
                                    name="{{ $field['name'] }}" 
                                    id="{{ $field['name'] }}" 
                                    class="form-control"
                                    {{ $field['required'] ?? false ? 'required' : '' }}
                                    value="{{ old($field['name']) }}"
                                    placeholder="Masukkan {{ strtolower($field['label']) }}"
                                >
                                @else
                                <input 
                                    type="{{ $field['type'] }}" 
                                    name="{{ $field['name'] }}" 
                                    id="{{ $field['name'] }}" 
                                    class="form-control"
                                    {{ $field['required'] ?? false ? 'required' : '' }}
                                    value="{{ old($field['name']) }}"
                                    placeholder="Masukkan {{ strtolower($field['label']) }}"
                                >
                                @endif
                                
                                @error($field['name'])
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="alert alert-warning">
                    <h6><i class="fas fa-exclamation-triangle me-2"></i>Perhatian:</h6>
                    <ul class="mb-0">
                        <li>Pastikan data yang diisi sudah benar dan sesuai dengan dokumen</li>
                        <li>Pengajuan akan diverifikasi oleh admin dalam waktu 1-3 hari kerja</li>
                        <li>Anda dapat melacak status pengajuan di dashboard</li>
                    </ul>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ url('/warga/ajuan') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane me-1"></i> Kirim Pengajuan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.bg-light {
    background-color: #f8f9fa !important;
}
</style>
@endsection