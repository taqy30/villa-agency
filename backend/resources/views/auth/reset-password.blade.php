<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="{{ asset('assets/css/poppins-fonts.css') }}" rel="stylesheet">
    <title>{{ __('Reset Password') }} - Villa Agency</title>
    
    <!-- Bootstrap core CSS -->
    <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/fontawesome.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/templatemo-villa-agency.css') }}">
    
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/sweetalert2.min.css') }}">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f6f6f6 0%, #ffffff 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow-x: hidden;
        }
        
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('{{ asset("assets/images/auth-bg.jpg") }}') center/cover no-repeat;
            opacity: 0.03;
            z-index: 0;
        }
        
        .auth-wrapper {
            width: 100%;
            max-width: 480px;
            position: relative;
            z-index: 1;
            animation: fadeInUp 0.6s ease-out;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .auth-card {
            background: #ffffff;
            border-radius: 30px;
            box-shadow: 0px 10px 40px rgba(0, 0, 0, 0.08);
            padding: 60px 50px;
            position: relative;
            overflow: hidden;
        }
        
        .auth-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #f35525 0%, #ff8c42 100%);
        }
        
        .auth-header {
            text-align: center;
            margin-bottom: 45px;
            animation: fadeInDown 0.8s ease-out;
        }
        
        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .auth-header h1 {
            font-size: 36px;
            font-weight: 700;
            color: #1e1e1e;
            margin-bottom: 12px;
            text-transform: capitalize;
            line-height: 1.2;
        }
        
        .auth-header p {
            font-size: 15px;
            color: #7a7a7a;
            font-weight: 400;
            line-height: 1.6;
        }
        
        .form-group {
            margin-bottom: 28px;
            animation: fadeInLeft 0.8s ease-out;
            animation-fill-mode: both;
        }
        
        .form-group:nth-child(1) {
            animation-delay: 0.1s;
        }
        
        .form-group:nth-child(2) {
            animation-delay: 0.2s;
        }
        
        .form-group:nth-child(3) {
            animation-delay: 0.3s;
        }
        
        @keyframes fadeInLeft {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 500;
            color: #1e1e1e;
            margin-bottom: 10px;
            text-transform: capitalize;
        }
        
        .form-control {
            width: 100%;
            height: 50px;
            padding: 0px 20px;
            font-size: 14px;
            color: #1e1e1e;
            background-color: #f6f6f6;
            border: none;
            border-radius: 25px;
            transition: all 0.3s;
            font-family: 'Poppins', sans-serif;
        }
        
        .form-control:focus {
            outline: none;
            background-color: #ffffff;
            box-shadow: 0 0 0 3px rgba(243, 85, 37, 0.1);
            border: 1px solid #f35525;
        }
        
        .form-control::placeholder {
            color: #7a7a7a;
            font-weight: 400;
        }
        
        .invalid-feedback {
            display: block;
            width: 100%;
            margin-top: 8px;
            font-size: 13px;
            color: #f35525;
            font-weight: 400;
            padding-left: 5px;
        }
        
        .form-control.is-invalid {
            background-color: #fff5f5;
            border: 1px solid #f35525;
        }
        
        .password-input-wrapper {
            position: relative;
            width: 100%;
        }
        
        .password-toggle {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: #7a7a7a;
            font-size: 16px;
            padding: 0;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
            z-index: 10;
        }
        
        .password-toggle:hover {
            color: #f35525;
        }
        
        .password-toggle:focus {
            outline: none;
            color: #f35525;
        }
        
        .password-input-wrapper .form-control {
            padding-right: 55px;
        }
        
        .btn-primary {
            width: 100%;
            height: 50px;
            padding: 0px 30px;
            font-size: 15px;
            font-weight: 500;
            color: #fff;
            background-color: #1e1e1e;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            transition: all 0.3s;
            font-family: 'Poppins', sans-serif;
            text-transform: capitalize;
            animation: fadeInUp 0.8s ease-out 0.4s both;
        }
        
        .btn-primary:hover {
            background-color: #f35525;
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0px 8px 20px rgba(243, 85, 37, 0.3);
        }
        
        .btn-primary:active {
            transform: translateY(0);
        }
        
        .alert {
            padding: 16px 20px;
            margin-bottom: 30px;
            border-radius: 25px;
            font-size: 14px;
            border: none;
            font-weight: 400;
            animation: slideDown 0.4s ease-out;
        }
        
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .alert-danger {
            color: #fff;
            background-color: #f35525;
        }
        
        .alert-success {
            color: #fff;
            background-color: #4caf50;
        }
        
        .auth-footer {
            text-align: center;
            margin-top: 35px;
            padding-top: 35px;
            border-top: 1px solid #eee;
            animation: fadeIn 0.8s ease-out 0.5s both;
        }
        
        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }
        
        .auth-footer p {
            font-size: 14px;
            color: #7a7a7a;
            margin-bottom: 0;
            font-weight: 400;
        }
        
        .auth-footer a {
            color: #f35525;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .auth-footer a:hover {
            color: #ff8c42;
            text-decoration: none;
        }
        
        .back-link {
            text-align: center;
            margin-top: 30px;
            animation: fadeIn 0.8s ease-out 0.6s both;
        }
        
        .back-link a {
            font-size: 14px;
            color: #7a7a7a;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
            font-weight: 400;
        }
        
        .back-link a:hover {
            color: #f35525;
        }
        
        .back-link a i {
            font-size: 12px;
        }
        
        @media (max-width: 576px) {
            .auth-card {
                padding: 45px 35px;
                border-radius: 25px;
            }
            
            .auth-header h1 {
                font-size: 30px;
            }
            
            .auth-header p {
                font-size: 14px;
            }
            
            .form-control {
                height: 48px;
                font-size: 14px;
            }
            
            .btn-primary {
                height: 48px;
                font-size: 14px;
            }
        }
        
        @media (max-width: 400px) {
            .auth-card {
                padding: 35px 25px;
            }
        }
    </style>
</head>
<body>
    <div class="auth-wrapper">
        <div class="auth-card">
            <div class="auth-header">
                <h1>{{ __('Reset Password') }}</h1>
                <p>{{ __('Masukkan password baru Anda') }}</p>
            </div>

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                
                <input type="hidden" name="token" value="{{ $token }}">
                <input type="hidden" name="email" value="{{ $email }}">
                
                <div class="form-group">
                    <label for="password">{{ __('Password Baru') }}</label>
                    <div class="password-input-wrapper">
                        <input 
                            type="password" 
                            class="form-control @error('password') is-invalid @enderror" 
                            id="password" 
                            name="password" 
                            placeholder="{{ __('Masukkan password baru') }}"
                            required 
                            autofocus
                        >
                        <button type="button" class="password-toggle" onclick="togglePassword('password')" aria-label="Toggle password visibility">
                            <i class="fa fa-eye" id="password-toggle-icon"></i>
                        </button>
                    </div>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation">{{ __('Konfirmasi Password') }}</label>
                    <div class="password-input-wrapper">
                        <input 
                            type="password" 
                            class="form-control @error('password_confirmation') is-invalid @enderror" 
                            id="password_confirmation" 
                            name="password_confirmation" 
                            placeholder="{{ __('Masukkan ulang password baru') }}"
                            required
                        >
                        <button type="button" class="password-toggle" onclick="togglePassword('password_confirmation')" aria-label="Toggle password visibility">
                            <i class="fa fa-eye" id="password_confirmation-toggle-icon"></i>
                        </button>
                    </div>
                    @error('password_confirmation')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">{{ __('Reset Password') }}</button>
            </form>

            <div class="auth-footer">
                <p>{{ __('Ingat password Anda?') }} <a href="{{ route('login') }}">{{ __('Kembali ke Login') }}</a></p>
            </div>
        </div>

        <div class="back-link">
            <a href="{{ route('site.home') }}">
                <i class="fa fa-arrow-left"></i>
                <span>{{ __('Kembali ke beranda') }}</span>
            </a>
        </div>
    </div>

    <!-- SweetAlert2 JS -->
    <script src="{{ asset('assets/js/sweetalert2.min.js') }}"></script>
    
    <!-- Password Toggle Script -->
    <script>
        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(inputId + '-toggle-icon');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>
    
    <!-- SweetAlert2 Messages -->
    @if(session('error') || $errors->any())
    <script>
        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: '{{ __('Error!') }}',
                text: '{{ session('error') }}',
                confirmButtonColor: '#f35525',
                confirmButtonText: '{{ __('OK') }}'
            });
        @endif

        @if($errors->any())
            Swal.fire({
                icon: 'error',
                title: '{{ __('Error Validasi!') }}',
                html: '<ul style="text-align: left; margin: 10px 0;">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>',
                confirmButtonColor: '#f35525',
                confirmButtonText: '{{ __('OK') }}'
            });
        @endif
    </script>
    @endif
</body>
</html>

