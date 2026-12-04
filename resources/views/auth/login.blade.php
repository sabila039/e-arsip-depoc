<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - E-Arsip Cirebon</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

        :root {
            --g-900: #064e3b;
            --g-800: #0b5d43;
            --g-700: #0f6b4b;
            --g-600: #14805a;
            --g-100: #e3f4ec;
            --g-50:  #f0faf5;
            --text:  #475569;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Plus Jakarta Sans', 'Poppins', sans-serif;
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            background: linear-gradient(180deg, #f4fbf7 0%, #e9f5ee 100%);
        }

        /* ===== BACKGROUND ===== */
        .bg-wave { position: fixed; z-index: 0; pointer-events: none; }
        .bg-wave-tl { top: 0; left: 0; width: 38vw; min-width: 380px; }
        .bg-wave-br { bottom: 0; right: 0; width: 42vw; min-width: 420px; }

        .bg-dots {
            position: fixed;
            z-index: 0;
            pointer-events: none;
            background-image: radial-gradient(circle, #6fb593 2.2px, transparent 2.6px);
            background-size: 25px 25px;
            opacity: .6;
        }
        .dots-tr { top: 48px; right: 50px; width: 150px; height: 100px; }
        .dots-bl { bottom: 70px; left: 40px; width: 150px; height: 150px; }

        .bg-tower {
            position: fixed;
            right: 1%;
            bottom: 0;
            height: 72vh;
            z-index: 0;
            opacity: .16;
            pointer-events: none;
        }

        /* ===== CARD ===== */
        .login-card {
            display: flex;
            width: 100%;
            max-width: 1060px;
            min-height: 560px;
            background: #fff;
            border-radius: 34px;
            box-shadow: 0 30px 70px rgba(6, 78, 59, .18), 0 6px 18px rgba(6, 78, 59, .08);
            overflow: hidden;
            position: relative;
            z-index: 10;
            margin: 20px;
        }

        /* ===== LEFT ===== */
        .login-left {
            width: 45%;
            padding: 60px 36px 150px;
            color: #fff;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            position: relative;
            overflow: hidden;
            background: linear-gradient(160deg, #0d6b4a 0%, #08523a 55%, #064632 100%);
        }
        .login-left::before {
            content: "";
            position: absolute;
            top: -120px; left: -120px;
            width: 380px; height: 380px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255,255,255,.14), transparent 70%);
        }
        .left-curve {
            position: absolute;
            inset: 0;
            width: 100%; height: 100%;
            z-index: 0;
        }
        .left-building {
            position: absolute;
            left: 0; bottom: 0;
            width: 100%; height: 44%;
            background: url('{{ asset('images/gedung.jpg') }}') center bottom / cover no-repeat;
            -webkit-mask-image: linear-gradient(to top, #000 70%, transparent);
                    mask-image: linear-gradient(to top, #000 70%, transparent);
            z-index: 1;
        }
        .left-wave-bottom {
            position: absolute;
            left: 0; bottom: 0;
            width: 100%;
            z-index: 2;
        }

        .logo-box {
            width: 96px; height: 96px;
            border-radius: 26px;
            background: #fff;
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 18px;
            box-shadow: 0 14px 28px rgba(0,0,0,.25);
            position: relative; z-index: 3;
        }
        .logo-box img { width: 72%; height: 72%; object-fit: contain; border-radius: 10px; }

        .brand-title {
            font-size: 2.7rem;
            font-weight: 800;
            letter-spacing: .5px;
            margin: 0 0 20px;
            text-shadow: 0 3px 10px rgba(0,0,0,.25);
            position: relative; z-index: 3;
        }

        /* ===== RIGHT ===== */
        .login-right {
            width: 55%;
            padding: 52px 56px 34px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: #fff;
        }

        .welcome-title {
            font-size: 2.05rem;
            font-weight: 800;
            color: var(--g-900);
            margin: 0 0 8px;
            letter-spacing: -.3px;
        }
        .welcome-subtitle {
            font-size: 1.02rem;
            color: var(--text);
            margin: 0 0 16px;
        }

        .accent-line {
            width: 135px; height: 4px;
            border-radius: 4px;
            margin-bottom: 30px;
            background: linear-gradient(90deg, var(--g-600) 0 52%, #e5ebe8 52% 100%);
        }

        /* ===== FIELD ===== */
        .field { position: relative; margin-bottom: 22px; }

        .field-icon {
            position: absolute;
            left: 0; top: 0;
            width: 58px; height: 58px;
            border-radius: 18px;
            background: linear-gradient(145deg, #eefaf4, #d7efe3);
            color: var(--g-800);
            font-size: 1.35rem;
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 8px 18px rgba(20, 128, 90, .18), inset 0 1px 0 rgba(255,255,255,.9);
            z-index: 3;
        }

        .field label {
            display: block;
            height: 36px;
            line-height: 30px;
            padding-left: 74px;
            font-size: 1rem;
            font-weight: 700;
            color: var(--g-800);
            margin: 0;
        }

        .input-wrap { position: relative; }

        .form-control-custom {
            width: 100%;
            height: 56px;
            padding: 0 54px 0 80px;
            font-family: inherit;
            font-size: 1rem;
            color: #1e293b;
            background: #fff;
            border: 1.5px solid #e3e8e6;
            border-radius: 18px;
            box-shadow: 0 2px 6px rgba(15, 23, 42, .04);
            transition: border-color .2s, box-shadow .2s;
        }
        .form-control-custom::placeholder { color: #8a97a0; }
        .form-control-custom:focus {
            outline: none;
            border-color: var(--g-600);
            box-shadow: 0 0 0 4px rgba(20, 128, 90, .12);
        }

        .toggle-pass {
            position: absolute;
            right: 8px; top: 50%;
            transform: translateY(-50%);
            border: 0; background: transparent;
            width: 42px; height: 42px;
            color: #475569;
            font-size: 1.3rem;
            display: flex; align-items: center; justify-content: center;
            z-index: 4;
        }
        .toggle-pass:hover { color: var(--g-700); }

        /* ===== BUTTON ===== */
        .btn-login {
            width: 100%;
            height: 62px;
            margin-top: 6px;
            border: 0;
            border-radius: 18px;
            color: #fff;
            font-family: inherit;
            font-size: 1.15rem;
            font-weight: 700;
            display: flex; align-items: center; justify-content: center; gap: 14px;
            background: linear-gradient(90deg, #14805a 0%, #0b5d43 60%, #064632 100%);
            box-shadow: 0 12px 24px rgba(11, 93, 67, .32);
            transition: transform .2s, box-shadow .2s;
        }
        .btn-login i { font-size: 1.5rem; }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 16px 30px rgba(11, 93, 67, .4);
            color: #fff;
        }

        .footer-divider {
            height: 1px;
            background: #e8edeb;
            margin: 30px 0 14px;
        }
        .footer-text {
            text-align: center;
            font-size: .82rem;
            color: #64748b;
            margin: 0;
        }

        .alert-login {
            background: #fee2e2; color: #dc2626;
            border-radius: 12px; border: 0;
            padding: 10px 14px; font-size: .85rem;
            margin-bottom: 20px;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 860px) {
            body { overflow-y: auto; align-items: flex-start; }
            .bg-tower { display: none; }
            .login-card { flex-direction: column; border-radius: 26px; }
            .login-left { width: 100%; padding: 40px 24px 120px; }
            .login-right { width: 100%; padding: 40px 26px 28px; }
            .brand-title { font-size: 2.1rem; }
            .welcome-title { font-size: 1.7rem; }
        }
    </style>
</head>
<body>

    <!-- ===== Ornamen background ===== -->
    <svg class="bg-wave bg-wave-tl" viewBox="0 0 640 400" preserveAspectRatio="xMinYMin slice" xmlns="http://www.w3.org/2000/svg">
        <defs>
            <linearGradient id="gTL" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0" stop-color="#0b6a4a"/><stop offset="1" stop-color="#53a883"/>
            </linearGradient>
        </defs>
        <path d="M0 0H420C360 40 300 60 220 85C140 110 60 140 0 230Z" fill="#a9d6c0" opacity=".55"/>
        <path d="M0 0H330C270 30 210 45 150 65C90 85 40 110 0 160Z" fill="url(#gTL)" opacity=".85"/>
        <path d="M0 0H210C160 20 100 40 0 80Z" fill="#0a5c40"/>
    </svg>

    <svg class="bg-wave bg-wave-br" viewBox="0 0 700 330" preserveAspectRatio="xMaxYMax slice" xmlns="http://www.w3.org/2000/svg">
        <defs>
            <linearGradient id="gBR" x1="0" y1="1" x2="1" y2="0">
                <stop offset="0" stop-color="#074c37"/><stop offset="1" stop-color="#4fa57f"/>
            </linearGradient>
        </defs>
        <path d="M700 40C620 60 540 110 450 170C380 220 300 290 240 330H700Z" fill="#a9d6c0" opacity=".5"/>
        <path d="M700 110C640 130 570 170 500 220C450 255 410 295 380 330H700Z" fill="url(#gBR)" opacity=".85"/>
        <path d="M700 190C650 210 600 250 560 290C540 310 525 320 515 330H700Z" fill="#064632"/>
    </svg>

    <div class="bg-dots dots-tr"></div>
    <div class="bg-dots dots-bl"></div>

    <!-- siluet menara -->
    <svg class="bg-tower" viewBox="0 0 200 520" xmlns="http://www.w3.org/2000/svg" fill="#0f6b4b">
        <path d="M100 0l6 28h-12z"/>
        <rect x="97" y="26" width="6" height="18"/>
        <path d="M78 66q22-26 44 0v14H78z"/>
        <rect x="82" y="80" width="36" height="40"/>
        <path d="M66 120h68l-8 16H74z"/>
        <rect x="76" y="136" width="48" height="56"/>
        <path d="M60 192h80l-10 16H70z"/>
        <rect x="70" y="208" width="60" height="90"/>
        <path d="M54 298h92l-10 16H64z"/>
        <rect x="64" y="314" width="72" height="206"/>
        <rect x="30" y="440" width="140" height="80" rx="4"/>
    </svg>

    <!-- ===== Kartu login ===== -->
    <div class="login-card">

        <!-- Sisi kiri -->
        <div class="login-left">
            <svg class="left-curve" viewBox="0 0 480 560" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M480 120C400 150 330 230 250 330C190 405 100 450 0 460V560H480Z" fill="#05402e" opacity=".55"/>
                <path d="M480 0V120C400 150 330 230 250 330C190 405 100 450 0 460V300C120 280 260 180 330 0Z" fill="#0c6a4a" opacity=".35"/>
            </svg>

            <div class="left-building"></div>

            <div class="logo-box">
                <img src="{{ asset('images/logo.jpg') }}" alt="Logo" onerror="this.src='https://via.placeholder.com/80?text=Logo'">
            </div>
            <h1 class="brand-title">E-ARSIP</h1>
            
            <!-- TEKS & BADGE LOKASI YANG SUDAH DIPERBAIKI -->
            <div class="text-center mx-auto" style="position: relative; z-index: 3; max-width: 95%;">
                <p class="text-white fw-semibold mb-4" style="font-size: 0.95rem; line-height: 1.5;">
                    Perancangan aplikasi 
                    <span style="color: #fcd34d; font-weight: 700;">e-arsip</span> 
                    untuk optimalisasi perancangan dan penyimpanan dokumen arsip statis di 
                    <span style="color: #fcd34d; font-weight: 700;">depo arsip C</span>
                </p>

                <div class="d-inline-flex align-items-center justify-content-center gap-2 px-3 py-2" 
                     style="border: 2px solid #fcd34d; border-radius: 50px; background-color: rgba(0, 0, 0, 0.15);">
                    <i class="bi bi-geo-alt-fill text-white" style="font-size: 1.1rem;"></i>
                    <span class="text-white fw-bold text-start" style="font-size: 0.75rem; line-height: 1.3;">
                        Dinas kearsipan dan perpustakaan<br>kabupaten cirebon
                    </span>
                </div>
            </div>
            <!-- AKHIR TEKS & BADGE -->
            
        </div>

        <!-- Sisi kanan -->
        <div class="login-right">
            <h2 class="welcome-title">Selamat Datang Kembali!</h2>
            <p class="welcome-subtitle">Silakan masuk menggunakan akun instansi Anda.</p>
            <div class="accent-line"></div>

            @if($errors->any())
                <div class="alert-login">
                    <i class="bi bi-exclamation-circle me-2"></i> {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST">
                @csrf

                <!-- Email / NIP -->
                <div class="field">
                    <div class="field-icon"><i class="bi bi-envelope-fill"></i></div>
                    <label for="emailInput">Email</label>
                    <div class="input-wrap">
                        <input type="email" id="emailInput" name="email" class="form-control-custom" placeholder="Masukkan email atau NIP" value="{{ old('email') }}" required autofocus>
                    </div>
                </div>

                <!-- Password -->
                <div class="field">
                    <div class="field-icon"><i class="bi bi-lock-fill"></i></div>
                    <label for="passwordInput">Password</label>
                    <div class="input-wrap">
                        <input type="password" id="passwordInput" name="password" class="form-control-custom" placeholder="Masukkan password" required>
                        <button type="button" class="toggle-pass" id="togglePassword" aria-label="Tampilkan password">
                            <i class="bi bi-eye-slash" id="iconEye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-login">
                    <i class="bi bi-box-arrow-in-right"></i> Masuk ke Sistem
                </button>
            </form>

            <div class="footer-divider"></div>
            <p class="footer-text">&copy; {{ date('Y') }} Dinas Kearsipan dan Perpustakaan Kabupaten Cirebon.</p>
        </div>
    </div>

    <script>
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput  = document.getElementById('passwordInput');
        const iconEye        = document.getElementById('iconEye');

        togglePassword.addEventListener('click', function () {
            const hidden = passwordInput.getAttribute('type') === 'password';
            passwordInput.setAttribute('type', hidden ? 'text' : 'password');
            iconEye.className = hidden ? 'bi bi-eye' : 'bi bi-eye-slash';
        });
    </script>
</body>
</html>