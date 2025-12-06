<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Surat {{ $surat->jenisSurat->nama }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 12pt;
            line-height: 1.6;
            color: #000;
            padding: 2cm 2.5cm;
        }
        
        /* Header Surat */
        .kop-surat {
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 4px double #000;
        }
        
        .kop-surat .header-row {
            display: table;
            width: 100%;
        }
        
        .logo {
            display: table-cell;
            width: 90px;
            vertical-align: middle;
            text-align: center;
        }
        
        .logo img {
            width: 80px;
            height: 80px;
        }
        
        .logo-placeholder {
            width: 80px;
            height: 80px;
            margin: 0 auto;
        }
        
        .logo-placeholder img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }
        
        .kop-content {
            display: table-cell;
            vertical-align: middle;
            text-align: center;
        }
        
        .kop-surat h1 {
            font-size: 16pt;
            font-weight: bold;
            margin-bottom: 2px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        
        .kop-surat h2 {
            font-size: 14pt;
            font-weight: bold;
            margin-bottom: 2px;
            text-transform: uppercase;
        }
        
        .kop-surat h3 {
            font-size: 18pt;
            font-weight: bold;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .kop-surat .alamat {
            font-size: 10pt;
            line-height: 1.4;
            margin-top: 5px;
        }
        
        /* Nomor Surat */
        .nomor-surat {
            text-align: center;
            margin: 25px 0;
            font-size: 11pt;
        }
        
        .nomor-surat table {
            margin: 0 auto;
            text-align: left;
        }
        
        .nomor-surat td {
            padding: 3px 0;
        }
        
        .nomor-surat td:first-child {
            width: 100px;
            font-weight: bold;
        }
        
        .nomor-surat td:nth-child(2) {
            width: 20px;
            text-align: center;
        }
        
        /* Judul Surat */
        .judul-surat {
            text-align: center;
            font-weight: bold;
            font-size: 13pt;
            margin: 30px 0;
            text-transform: uppercase;
            text-decoration: underline;
            letter-spacing: 1px;
        }
        
        /* Konten Surat */
        .isi-surat {
            text-align: justify;
            margin-bottom: 30px;
        }
        
        .isi-surat > p {
            margin-bottom: 15px;
            text-indent: 50px;
        }
        
        .isi-surat .no-indent {
            text-indent: 0;
            margin-bottom: 10px;
        }
        
        /* Table Data */
        .table-data {
            width: 90%;
            margin: 15px auto 20px 50px;
            font-size: 11pt;
            border-collapse: collapse;
        }
        
        .table-data tr {
            line-height: 1.8;
        }
        
        .table-data td {
            padding: 5px 0;
            vertical-align: top;
        }
        
        .table-data td:first-child {
            width: 200px;
            font-weight: 500;
        }
        
        .table-data td:nth-child(2) {
            width: 20px;
            text-align: center;
        }
        
        .table-data td:last-child {
            font-weight: normal;
        }
        
        /* Kotak Keterangan */
        .kotak-keterangan {
            border: 1px solid #000;
            padding: 15px 20px;
            margin: 20px 50px;
            background-color: #fafafa;
        }
        
        .kotak-keterangan p {
            margin: 8px 0;
            text-indent: 0;
            line-height: 1.7;
        }
        
        .kotak-keterangan .highlight {
            font-weight: bold;
        }
        
        /* Tanda Tangan */
        .ttd-area {
            margin-top: 50px;
            width: 100%;
        }
        
        .ttd-container {
            float: right;
            width: 300px;
            text-align: center;
        }
        
        .ttd-lokasi {
            margin-bottom: 10px;
            font-size: 11pt;
        }
        
        .ttd-jabatan {
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .ttd-space {
            height: 100px;
            position: relative;
            margin: 10px 0;
        }
        
        .cap-placeholder {
            width: 120px;
            height: 120px;
            margin: 0 auto;
            opacity: 0.6;
        }
        
        .cap-placeholder img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }
        
        .ttd-nama {
            font-weight: bold;
            text-decoration: underline;
            margin-top: 10px;
            margin-bottom: 3px;
        }
        
        .ttd-nip {
            font-size: 10pt;
            margin-top: 3px;
        }
        
        /* Footer & Tembusan */
        .tembusan {
            clear: both;
            margin-top: 80px;
            font-size: 11pt;
        }
        
        .tembusan p {
            margin: 5px 0;
        }
        
        .tembusan .title {
            font-weight: bold;
            text-decoration: underline;
            margin-bottom: 8px;
        }
        
        .catatan {
            margin-top: 30px;
            padding: 10px 15px;
            border-top: 1px solid #ccc;
            font-size: 10pt;
            font-style: italic;
            color: #555;
        }
        
        /* Page Break */
        .page-break {
            page-break-before: always;
        }
        
        /* Clear float */
        .clearfix::after {
            content: "";
            display: table;
            clear: both;
        }
    </style>
</head>
<body>
    <!-- Kop Surat -->
    <div class="kop-surat">
        <div class="header-row">
            <div class="logo">
                <div class="logo-placeholder">
                    <img src="{{ public_path('images/logo-kelurahan.png') }}" alt="Logo Kelurahan Kalibeber">
                </div>
            </div>
            <div class="kop-content">
                <h1>PEMERINTAH KABUPATEN WONOSOBO</h1>
                <h2>KECAMATAN WONOSOBO</h2>
                <h3>KELURAHAN KALIBEBER</h3>
                <div class="alamat">
                    Kalibeber, Kecamatan Wonosobo, Kabupaten Wonosobo, Jawa Tengah 56351<br>
                    Telepon: 08974466254 | Email: kelkalibeber@gmail.com<br>
                    Website: kelurahankalibeber.wonosobokab.go.id
                </div>
            </div>
        </div>
    </div>
    
    <!-- Nomor Surat -->
    <div class="nomor-surat">
        <table>
            @if($surat->nomor_surat)
            <tr>
                <td>Nomor</td>
                <td>:</td>
                <td>{{ $surat->nomor_surat }}</td>
            </tr>
            @endif
            <tr>
                <td>Lampiran</td>
                <td>:</td>
                <td>-</td>
            </tr>
            <tr>
                <td>Perihal</td>
                <td>:</td>
                <td>{{ $surat->jenisSurat->nama }}</td>
            </tr>
        </table>
    </div>
    
    <!-- Judul Surat -->
    <div class="judul-surat">
        {{ strtoupper($surat->jenisSurat->nama) }}
    </div>
    
    <!-- Isi Surat -->
    <div class="isi-surat">
        <p class="no-indent">Yang bertanda tangan di bawah ini:</p>
        
        <!-- Data Pejabat -->
        <table class="table-data">
            <tr>
                <td>Nama</td>
                <td>:</td>
                <td>Adji Pratama</td>
            </tr>
            <tr>
                <td>Jabatan</td>
                <td>:</td>
                <td>Lurah Kalibeber</td>
            </tr>
            <tr>
                <td>Alamat Kantor</td>
                <td>:</td>
                <td>Kantor Kelurahan Kalibeber, Kalibeber, Kec. Wonosobo</td>
            </tr>
        </table>
        
        <p class="no-indent">Dengan ini menerangkan bahwa:</p>
        
        <!-- Data Warga -->
        @php
            $dataForm = is_string($surat->data_form) ? json_decode($surat->data_form, true) : $surat->data_form;
        @endphp
        <table class="table-data">
            <tr>
                <td>Nama Lengkap</td>
                <td>:</td>
                <td>{{ strtoupper($surat->warga->name ?? '-') }}</td>
            </tr>
            <tr>
                <td>NIK</td>
                <td>:</td>
                <td>{{ $surat->warga->nik ?? '-' }}</td>
            </tr>
            <tr>
                <td>Tempat, Tanggal Lahir</td>
                <td>:</td>
                <td>
                    {{ $dataForm['tempat_lahir'] ?? '-' }}, 
                    @if(isset($dataForm['tanggal_lahir']))
                        {{ \Carbon\Carbon::parse($dataForm['tanggal_lahir'])->translatedFormat('d F Y') }}
                    @else
                        -
                    @endif
                </td>
            </tr>
            <tr>
                <td>Jenis Kelamin</td>
                <td>:</td>
                <td>{{ $dataForm['jenis_kelamin'] ?? '-' }}</td>
            </tr>
            <tr>
                <td>Agama</td>
                <td>:</td>
                <td>{{ $dataForm['agama'] ?? '-' }}</td>
            </tr>
            <tr>
                <td>Status Perkawinan</td>
                <td>:</td>
                <td>{{ $dataForm['status_perkawinan'] ?? '-' }}</td>
            </tr>
            <tr>
                <td>Pekerjaan</td>
                <td>:</td>
                <td>{{ $dataForm['pekerjaan'] ?? '-' }}</td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td>:</td>
                <td>{{ $surat->warga->alamat ?? '-' }}, Kelurahan Kalibeber, Kecamatan Wonosobo, Kabupaten Wonosobo</td>
            </tr>
        </table>
        
        <p>Adalah benar penduduk Kelurahan Kalibeber yang terdaftar dalam data kependudukan dan tercatat berdomisili di alamat tersebut di atas.</p>
        
        <!-- Konten berdasarkan jenis surat -->
        <p class="no-indent">Berdasarkan data dan keterangan yang ada, dengan ini diterangkan bahwa:</p>
        
        <div class="kotak-keterangan">
        @switch($surat->jenisSurat->nama)
            @case('Surat Keterangan Tidak Mampu')
                <p>1. Yang bersangkutan memiliki penghasilan sebesar <span class="highlight">Rp {{ number_format($surat->data_form['penghasilan'] ?? 0, 0, ',', '.') }}</span> per bulan.</p>
                <p>2. Memiliki jumlah tanggungan keluarga sebanyak <span class="highlight">{{ $surat->data_form['jumlah_tanggungan'] ?? 0 }} orang</span>.</p>
                <p>3. Berdasarkan verifikasi data, yang bersangkutan termasuk dalam kategori keluarga kurang mampu sesuai data Basis Data Terpadu (BDT) Kelurahan Kalibeber.</p>
                <p>4. Surat Keterangan ini dibuat untuk keperluan: <span class="highlight">{{ $surat->data_form['keperluan'] ?? '-' }}</span>.</p>
                @break
            
            @case('Surat Keterangan Domisili')
                <p>1. Yang bersangkutan bertempat tinggal di: <span class="highlight">{{ $surat->data_form['alamat_domisili'] ?? '-' }}</span>.</p>
                <p>2. Telah berdomisili dan menetap di alamat tersebut sejak tahun: <span class="highlight">{{ $surat->data_form['sejak_tahun'] ?? '-' }}</span>.</p>
                <p>3. Keterangan domisili ini berdasarkan data kependudukan dan rekomendasi dari RT/RW setempat.</p>
                <p>4. Status tempat tinggal: <span class="highlight">{{ $surat->data_form['status_tempat_tinggal'] ?? 'Milik Sendiri' }}</span>.</p>
                @break
            
            @case('Surat Pengantar Nikah')
                <p>1. Yang bersangkutan akan melangsungkan pernikahan dengan: <span class="highlight">{{ strtoupper($surat->data_form['nama_pasangan'] ?? '-') }}</span>.</p>
                <p>2. Pernikahan direncanakan akan dilaksanakan pada: <span class="highlight">
                    @if(isset($surat->data_form['tanggal_nikah']))
                        {{ \Carbon\Carbon::parse($surat->data_form['tanggal_nikah'])->translatedFormat('d F Y') }}
                    @else
                        -
                    @endif
                </span>.</p>
                <p>3. Bertempat di: <span class="highlight">{{ $surat->data_form['tempat_nikah'] ?? '-' }}</span>.</p>
                <p>4. Status perkawinan sebelumnya: <span class="highlight">{{ $surat->data_form['status_sebelumnya'] ?? 'Belum Pernah Menikah' }}</span>.</p>
                @break
            
            @default
                @if(is_array($surat->data_form))
                    @foreach($surat->data_form as $key => $value)
                        <p>{{ $loop->iteration }}. {{ ucwords(str_replace('_', ' ', $key)) }}: <span class="highlight">{{ $value }}</span></p>
                    @endforeach
                @endif
        @endswitch
        </div>
        
        <p>Demikian surat keterangan ini dibuat dengan sebenarnya berdasarkan data yang ada, untuk dapat dipergunakan sebagaimana mestinya.</p>
    </div>
    
    <!-- Tanda Tangan -->
    <div class="ttd-area clearfix">
        <div class="ttd-container">
            <div class="ttd-lokasi">
                Kalibeber, {{ $surat->tanggal_surat ? $surat->tanggal_surat->translatedFormat('d F Y') : now()->translatedFormat('d F Y') }}
            </div>
            <div class="ttd-jabatan">
                Lurah Kalibeber
            </div>
            
            <div class="ttd-space">
                <div class="cap-placeholder">
                    <img src="{{ asset('images/stempel-kelurahan.png') }}" alt="Stempel Kelurahan">
                </div>
            </div>
            
            <div class="ttd-nama">
                Adji Pratama
            </div>
            <div class="ttd-nip">
                NIP. 19650415 199003 1 001
            </div>
        </div>
    </div>
    
    <!-- Tembusan -->
    @if(in_array($surat->jenisSurat->nama, ['Surat Pengantar Nikah', 'Surat Keterangan Tidak Mampu']))
    <div class="tembusan">
        <p class="title">Tembusan:</p>
        @if($surat->jenisSurat->nama == 'Surat Pengantar Nikah')
        <p>1. Yth. Kepala Kantor Urusan Agama Kecamatan Wonosobo</p>
        <p>2. Arsip</p>
        @else
        <p>1. Arsip</p>
        @endif
    </div>
    @endif
    
    <!-- Catatan Admin -->
    @if($surat->catatan_admin)
    <div class="catatan">
        <strong>Catatan:</strong> {{ $surat->catatan_admin }}
    </div>
    @endif
</body>
</html>