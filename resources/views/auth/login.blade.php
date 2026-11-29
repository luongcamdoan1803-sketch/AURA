<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập — AURA FLORIST</title>
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- CSS của website -->
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <style>
        body {
            margin: 0;
            padding: 0;
        }
        .alert-error {
            position: relative;
            z-index: 2;
            margin-bottom: 20px;
            padding: 12px 15px;
            background-color: #f8d7da;
            color: #842029;
            border: 1px solid #f5c2c7;
            border-radius: 8px;
            font-size: 14px;
        }
        .auth-logo-wrap {
            position: relative;
            z-index: 2;
            text-align: center;
            margin-top: -6px;
            margin-bottom: -4px;
        }
        .auth-logo-wrap a {
            display: inline-block;
            line-height: 0;
        }
        .auth-logo-wrap img {
            height: 88px;
            width: auto;
            object-fit: contain;
            display: block;
            margin: 0 auto;
        }
        .auth-top-ornament {
            margin-bottom: 6px !important;
        }
    </style>
</head>

<body>
    <div class="auth-wrap">
        <div class="auth-card">

            <!-- LOGO THƯƠNG HIỆU -->
            <div class="auth-logo-wrap">
                <a href="{{ url('/') }}" title="Về trang chủ AURA FLORIST">
                    <img src="{{ asset('images/Logo.png') }}" alt="AURA FLORIST">
                </a>
            </div>

            <!-- HỌA TIẾT HOA ĐỒNG BỘ TRANG CHỦ -->
            <div class="auth-top-ornament">
                <span></span>
                <i class="bi bi-flower1"></i>
                <span></span>
            </div>

            <h1>Đăng nhập</h1>
            <p class="sub">
                Chào mừng bạn quay lại AURA FLORIST
            </p>

            <!-- THÔNG BÁO THÀNH CÔNG -->
            @if(session('status'))
                <div class="alert-success" style="position: relative; z-index: 2;">
                    {{ session('status') }}
                </div>
            @endif

            <!-- THÔNG BÁO LỖI -->
            @if(session('error'))
                <div class="alert-error">
                    {{ session('error') }}
                </div>
            @endif

            <!-- FORM ĐĂNG NHẬP -->
            <form action="{{ route('login.submit') }}" method="POST">
                @csrf

                <!-- EMAIL -->
                <div class="form-group">
                    <label for="email">
                        Email
                    </label>
                    <div class="auth-input-box">
                        <i class="bi bi-envelope left-icon"></i>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="Nhập email của bạn..."
                            required
                            autofocus
                        >
                    </div>
                    @error('email')
                        <div class="form-error">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- MẬT KHẨU -->
                <div class="form-group">
                    <label for="password">
                        Mật khẩu
                    </label>
                    <div class="auth-input-box">
                        <i class="bi bi-lock left-icon"></i>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Nhập mật khẩu..."
                            required
                        >
                        <button type="button" class="auth-eye-btn" onclick="toggleAuthPwd()" title="Hiện/Ẩn mật khẩu">
                            <i class="bi bi-eye" id="authEyeIcon"></i>
                        </button>
                    </div>
                    @error('password')
                        <div class="form-error">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- GHI NHỚ ĐĂNG NHẬP -->
                <div class="auth-remember">
                    <label>
                        <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                        Ghi nhớ đăng nhập
                    </label>
                </div>

                <!-- NÚT ĐĂNG NHẬP -->
                <button type="submit" class="btn-primary">
                    Đăng nhập
                </button>
            </form>

            <!-- ĐĂNG KÝ -->
            <p class="switch">
                Chưa có tài khoản?
                <a href="{{ route('register') }}">
                    Đăng ký ngay
                </a>
            </p>

            <!-- QUAY VỀ TRANG CHỦ -->
            <a href="{{ url('/') }}" class="auth-back-link">
                ← Quay về trang chủ
            </a>

        </div>
    </div>

    <script>
        function toggleAuthPwd() {
            const input = document.getElementById('password');
            const icon = document.getElementById('authEyeIcon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        }
    </script>
</body>

</html>
