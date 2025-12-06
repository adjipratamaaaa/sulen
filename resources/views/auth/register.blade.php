<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Sistem Surat Online</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Inter', sans-serif;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }

        /* Animated Background Elements */
        body::before {
            content: '';
            position: absolute;
            width: 600px;
            height: 600px;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 50%;
            top: -300px;
            right: -300px;
            animation: float 8s ease-in-out infinite;
        }

        body::after {
            content: '';
            position: absolute;
            width: 500px;
            height: 500px;
            background: rgba(255, 255, 255, 0.06);
            border-radius: 50%;
            bottom: -250px;
            left: -250px;
            animation: float 10s ease-in-out infinite reverse;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(30px) rotate(5deg); }
        }

        .register-container {
            max-width: 1200px;
            width: 100%;
            position: relative;
            z-index: 1;
        }

        .register-card {
            background: white;
            border-radius: 24px;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.25);
            overflow: hidden;
            display: grid;
            grid-template-columns: 1fr 1.5fr;
            animation: slideUp 0.6s ease-out;
        }

        @keyframes slideUp {
            from { 
                opacity: 0; 
                transform: translateY(40px); 
            }
            to { 
                opacity: 1; 
                transform: translateY(0); 
            }
        }

        .register-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 60px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .register-header::before {
            content: '';
            position: absolute;
            width: 250px;
            height: 250px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            top: -100px;
            left: -100px;
        }

        .register-header::after {
            content: '';
            position: absolute;
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 50%;
            bottom: -80px;
            right: -80px;
        }

        .logo-wrapper {
            position: relative;
            z-index: 1;
            margin-bottom: 30px;
        }

        .logo-circle {
            width: 120px;
            height: 120px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
            backdrop-filter: blur(10px);
            border: 3px solid rgba(255, 255, 255, 0.3);
            animation: pulse 2s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(255, 255, 255, 0.4); }
            50% { transform: scale(1.05); box-shadow: 0 0 0 20px rgba(255, 255, 255, 0); }
        }

        .logo-circle i {
            font-size: 50px;
            color: white;
        }

        .register-header h1 {
            font-size: 28px;
            margin-bottom: 10px;
            font-weight: 700;
            position: relative;
            z-index: 1;
        }

        .register-header p {
            opacity: 0.95;
            font-size: 15px;
            position: relative;
            z-index: 1;
            line-height: 1.6;
        }

        .register-body {
            padding: 50px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            max-height: 90vh;
            overflow-y: auto;
        }

        .register-body::-webkit-scrollbar {
            width: 8px;
        }

        .register-body::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .register-body::-webkit-scrollbar-thumb {
            background: #667eea;
            border-radius: 10px;
        }

        .form-title {
            margin-bottom: 30px;
        }

        .form-title h2 {
            font-size: 26px;
            font-weight: 700;
            color: #1a202c;
            margin-bottom: 8px;
        }

        .form-title p {
            color: #718096;
            font-size: 14px;
        }

        .form-label {
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .input-group {
            margin-bottom: 20px;
        }

        .input-group-text {
            background: #f7fafc;
            border: 2px solid #e2e8f0;
            border-right: none;
            border-radius: 12px 0 0 12px;
            color: #a0aec0;
            padding: 0 16px;
        }

        .form-control {
            border-radius: 0 12px 12px 0;
            padding: 13px 16px;
            border: 2px solid #e2e8f0;
            border-left: none;
            transition: all 0.3s;
            font-size: 15px;
            background: #f7fafc;
        }

        .form-control:focus {
            border-color: #667eea;
            background: white;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
            outline: none;
        }

        .input-group:focus-within .input-group-text {
            border-color: #667eea;
            background: white;
        }

        .form-control.is-invalid {
            border-color: #e53e3e;
        }

        .form-control.is-valid {
            border-color: #10b981;
        }

        .password-requirements {
            background: #f7fafc;
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 20px;
            border-left: 4px solid #667eea;
            font-size: 13px;
        }

        .password-requirements h6 {
            color: #667eea;
            margin-bottom: 12px;
            font-size: 14px;
            font-weight: 600;
        }

        .requirement-item {
            display: flex;
            align-items: center;
            margin-bottom: 6px;
            color: #4a5568;
        }

        .requirement-item i {
            margin-right: 8px;
            font-size: 12px;
        }

        .requirement-item.valid i {
            color: #10b981;
        }

        .requirement-item.invalid i {
            color: #cbd5e0;
        }

        .form-check {
            margin-bottom: 24px;
        }

        .form-check-input {
            border-radius: 6px;
            border: 2px solid #cbd5e0;
            width: 20px;
            height: 20px;
            margin-top: 0;
        }

        .form-check-input:checked {
            background-color: #667eea;
            border-color: #667eea;
        }

        .form-check-label {
            font-size: 14px;
            color: #4a5568;
            margin-left: 8px;
        }

        .btn-register {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            padding: 14px;
            border-radius: 12px;
            font-weight: 600;
            width: 100%;
            transition: all 0.3s;
            font-size: 16px;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
            margin-bottom: 20px;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.5);
        }

        .btn-register:active {
            transform: translateY(0);
        }

        .register-footer {
            text-align: center;
            padding: 24px 40px;
            background: #f7fafc;
            border-top: 1px solid #e2e8f0;
            grid-column: 1 / -1;
        }

        .register-footer a {
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
            font-size: 14px;
            transition: all 0.3s;
        }

        .register-footer a:hover {
            color: #764ba2;
            text-decoration: underline;
        }

        .invalid-feedback {
            font-size: 13px;
            color: #e53e3e;
            margin-top: 6px;
        }

        .form-text {
            font-size: 12px;
            color: #718096;
            margin-top: 4px;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .register-card {
                grid-template-columns: 1fr;
            }

            .register-header {
                padding: 40px 30px;
            }

            .register-body {
                padding: 40px 30px;
                max-height: none;
            }

            .logo-circle {
                width: 90px;
                height: 90px;
            }

            .logo-circle i {
                font-size: 40px;
            }

            .register-header h1 {
                font-size: 24px;
            }

            .form-title h2 {
                font-size: 24px;
            }
        }
    </style>
</head>

<body>
    <div class="register-container">
        <div class="register-card">

            <!-- LEFT SIDE - HEADER -->
            <div class="register-header">
                <div class="logo-wrapper">
                    <div class="logo-circle">
                        <i class="fas fa-user-plus"></i>
                    </div>
                </div>
                <h1>Sistem Surat Online</h1>
                <p>Kelurahan Kalibeber<br>Kecamatan Mojotengah<br>Kabupaten Wonosobo</p>
            </div>

            <!-- RIGHT SIDE - FORM -->
            <div class="register-body">
                <div class="form-title">
                    <h2>Buat Akun Baru</h2>
                    <p>Daftar untuk mengajukan surat secara online</p>
                </div>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <!-- NAMA & NIK -->
                    <div class="row">
                        <div class="col-md-6">
                            <label for="name" class="form-label">
                                <i class="fas fa-user me-1"></i> Nama Lengkap
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-user"></i>
                                </span>
                                <input 
                                    id="name" 
                                    type="text" 
                                    class="form-control @error('name') is-invalid @enderror" 
                                    name="name" 
                                    value="{{ old('name') }}" 
                                    required 
                                    autocomplete="name" 
                                    autofocus
                                    placeholder="Nama lengkap"
                                >
                            </div>
                            @error('name')
                                <div class="invalid-feedback d-block">
                                    <i class="fas fa-exclamation-circle me-1"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="nik" class="form-label">
                                <i class="fas fa-id-card me-1"></i> NIK
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-id-card"></i>
                                </span>
                                <input 
                                    id="nik" 
                                    type="text" 
                                    class="form-control @error('nik') is-invalid @enderror" 
                                    name="nik" 
                                    value="{{ old('nik') }}" 
                                    required 
                                    autocomplete="nik"
                                    placeholder="16 digit NIK"
                                    pattern="[0-9]{16}"
                                    maxlength="16"
                                    minlength="16"
                                >
                            </div>
                            <small class="form-text">Masukkan 16 digit NIK sesuai KTP</small>
                            @error('nik')
                                <div class="invalid-feedback d-block">
                                    <i class="fas fa-exclamation-circle me-1"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>

                    <!-- EMAIL -->
                    <label for="email" class="form-label">
                        <i class="fas fa-envelope me-1"></i> Email
                    </label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fas fa-at"></i>
                        </span>
                        <input 
                            id="email" 
                            type="email" 
                            class="form-control @error('email') is-invalid @enderror" 
                            name="email" 
                            value="{{ old('email') }}" 
                            required 
                            autocomplete="email"
                            placeholder="nama@email.com"
                        >
                    </div>
                    @error('email')
                        <div class="invalid-feedback d-block">
                            <i class="fas fa-exclamation-circle me-1"></i> {{ $message }}
                        </div>
                    @enderror

                    <!-- PASSWORD & KONFIRMASI -->
                    <div class="row">
                        <div class="col-md-6">
                            <label for="password" class="form-label">
                                <i class="fas fa-lock me-1"></i> Password
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-key"></i>
                                </span>
                                <input 
                                    id="password" 
                                    type="password" 
                                    class="form-control @error('password') is-invalid @enderror" 
                                    name="password" 
                                    required 
                                    autocomplete="new-password"
                                    placeholder="Minimal 8 karakter"
                                >
                            </div>
                            @error('password')
                                <div class="invalid-feedback d-block">
                                    <i class="fas fa-exclamation-circle me-1"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="password_confirmation" class="form-label">
                                <i class="fas fa-lock me-1"></i> Konfirmasi Password
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-key"></i>
                                </span>
                                <input 
                                    id="password_confirmation" 
                                    type="password" 
                                    class="form-control" 
                                    name="password_confirmation" 
                                    required 
                                    autocomplete="new-password"
                                    placeholder="Ulangi password"
                                >
                            </div>
                        </div>
                    </div>

                    <!-- PASSWORD REQUIREMENTS -->
                    <div class="password-requirements">
                        <h6><i class="fas fa-info-circle me-2"></i>Persyaratan Password:</h6>
                        <div class="requirement-item invalid" id="req-length">
                            <i class="fas fa-circle"></i>
                            Minimal 8 karakter
                        </div>
                        <div class="requirement-item invalid" id="req-uppercase">
                            <i class="fas fa-circle"></i>
                            Minimal 1 huruf besar
                        </div>
                        <div class="requirement-item invalid" id="req-lowercase">
                            <i class="fas fa-circle"></i>
                            Minimal 1 huruf kecil
                        </div>
                        <div class="requirement-item invalid" id="req-number">
                            <i class="fas fa-circle"></i>
                            Minimal 1 angka
                        </div>
                    </div>

                    <!-- ALAMAT & TELEPON -->
                    <div class="row">
                        <div class="col-md-7">
                            <label for="alamat" class="form-label">
                                <i class="fas fa-home me-1"></i> Alamat
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-home"></i>
                                </span>
                                <input 
                                    id="alamat" 
                                    type="text" 
                                    class="form-control @error('alamat') is-invalid @enderror" 
                                    name="alamat" 
                                    value="{{ old('alamat') }}" 
                                    required 
                                    autocomplete="alamat"
                                    placeholder="Alamat lengkap"
                                >
                            </div>
                            @error('alamat')
                                <div class="invalid-feedback d-block">
                                    <i class="fas fa-exclamation-circle me-1"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="col-md-5">
                            <label for="no_telepon" class="form-label">
                                <i class="fas fa-phone me-1"></i> No. Telepon
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-phone"></i>
                                </span>
                                <input 
                                    id="no_telepon" 
                                    type="tel" 
                                    class="form-control @error('no_telepon') is-invalid @enderror" 
                                    name="no_telepon" 
                                    value="{{ old('no_telepon') }}" 
                                    required 
                                    autocomplete="tel"
                                    placeholder="0812-3456-7890"
                                >
                            </div>
                            @error('no_telepon')
                                <div class="invalid-feedback d-block">
                                    <i class="fas fa-exclamation-circle me-1"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>

                    <!-- TERMS -->
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="terms" id="terms" required>
                        <label class="form-check-label" for="terms">
                            Saya setuju dengan 
                            <a href="#" class="text-decoration-none" style="color: #667eea;">Syarat & Ketentuan</a>
                        </label>
                    </div>

                    <!-- BUTTON REGISTER -->
                    <button type="submit" class="btn btn-register">
                        <i class="fas fa-user-plus me-2"></i> Daftar Sekarang
                    </button>
                </form>
            </div>

            <!-- FOOTER -->
            <div class="register-footer">
                <p class="mb-0">
                    Sudah punya akun? 
                    <a href="{{ route('login') }}">
                        <i class="fas fa-sign-in-alt me-1"></i> Masuk di sini
                    </a>
                </p>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Password validation
        const passwordInput = document.getElementById('password');
        const passwordConfirmInput = document.getElementById('password_confirmation');
        
        function validatePassword() {
            const password = passwordInput.value;
            
            const lengthValid = password.length >= 8;
            updateRequirement('req-length', lengthValid);
            
            const uppercaseValid = /[A-Z]/.test(password);
            updateRequirement('req-uppercase', uppercaseValid);
            
            const lowercaseValid = /[a-z]/.test(password);
            updateRequirement('req-lowercase', lowercaseValid);
            
            const numberValid = /\d/.test(password);
            updateRequirement('req-number', numberValid);
            
            if (passwordConfirmInput.value) {
                validatePasswordConfirmation();
            }
        }
        
        function validatePasswordConfirmation() {
            const password = passwordInput.value;
            const confirmPassword = passwordConfirmInput.value;
            
            if (password === confirmPassword && confirmPassword !== '') {
                passwordConfirmInput.classList.remove('is-invalid');
                passwordConfirmInput.classList.add('is-valid');
            } else if (confirmPassword !== '') {
                passwordConfirmInput.classList.remove('is-valid');
                passwordConfirmInput.classList.add('is-invalid');
            }
        }
        
        function updateRequirement(elementId, isValid) {
            const element = document.getElementById(elementId);
            const icon = element.querySelector('i');
            
            if (isValid) {
                element.classList.remove('invalid');
                element.classList.add('valid');
                icon.classList.remove('fa-circle');
                icon.classList.add('fa-check-circle');
            } else {
                element.classList.remove('valid');
                element.classList.add('invalid');
                icon.classList.remove('fa-check-circle');
                icon.classList.add('fa-circle');
            }
        }
        
        passwordInput.addEventListener('input', validatePassword);
        passwordConfirmInput.addEventListener('input', validatePasswordConfirmation);
        
        // Format phone number
        document.getElementById('no_telepon').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length > 0) {
                value = value.substring(0, 12);
                if (value.length > 4) {
                    value = value.substring(0, 4) + '-' + value.substring(4);
                }
                if (value.length > 9) {
                    value = value.substring(0, 9) + '-' + value.substring(9);
                }
            }
            e.target.value = value;
        });

        // Format NIK (only numbers)
        document.getElementById('nik').addEventListener('input', function(e) {
            e.target.value = e.target.value.replace(/\D/g, '').substring(0, 16);
        });

        // Smooth animations on load
        document.addEventListener('DOMContentLoaded', function() {
            const card = document.querySelector('.register-card');
            card.style.opacity = '0';
            card.style.transform = 'translateY(30px)';

            setTimeout(() => {
                card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, 100);
        });
    </script>
</body>
</html>