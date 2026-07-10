<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Manajemen Stok LCL</title>

    <link rel="shortcut icon" href="/mazer/assets/compiled/svg/favicon.svg" type="image/x-icon">
    <link rel="stylesheet" href="/mazer/assets/compiled/css/app.css">
    <link rel="stylesheet" href="/mazer/assets/compiled/css/app-dark.css">
    <link rel="stylesheet" href="/mazer/assets/compiled/css/auth.css">

    {{-- Toastify --}}
    <link rel="stylesheet" href="/mazer/assets/extensions/toastify-js/src/toastify.css">

    <style>
        /* === DESAIN ENTERPRISE PREMIUM === */

        body,
        html {
            height: 100%;
            margin: 0;
            font-family: 'Inter', 'Nunito', sans-serif;
            background-color: #ffffff;
        }

        .row.h-100 {
            margin: 0 !important;
        }

        /* -- Panel Kiri (Branding & Image) -- */
        .premium-bg-panel {
            background: linear-gradient(135deg, rgba(10, 25, 47, 0.92) 0%, rgba(17, 34, 64, 0.75) 100%), url('/img/background/BG-ptlemata.jpg');
            background-size: cover;
            background-position: center;
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            /* Menyebar konten atas, tengah, bawah */
            padding: 4rem;
            color: #ffffff;
            position: relative;
        }

        /* Garis aksen emas di sebelah kanan gambar */
        .premium-bg-panel::after {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            height: 100%;
            width: 5px;
            background: #eab308;
            /* Warna Emas/Kuning Korporat */
            z-index: 10;
        }

        .brand-logo img {
            max-height: 50px;
            filter: brightness(0) invert(1);
            /* Ubah ke putih jika logo berwarna gelap */
            margin-bottom: 2rem;
        }

        .brand-messaging {
            margin-top: auto;
            margin-bottom: auto;
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 1.5rem;
            letter-spacing: -1px;
        }

        .hero-subtitle {
            font-size: 1.25rem;
            font-weight: 300;
            color: #94a3b8;
            max-width: 80%;
            line-height: 1.6;
        }

        .footer-brand {
            font-size: 0.85rem;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        /* -- Panel Kanan (Form Login) -- */
        .premium-form-panel {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3rem;
            background-color: #ffffff;
            overflow-y: auto;
        }

        .form-wrapper {
            width: 100%;
            max-width: 400px;
            /* Ukuran pas agar tidak terlalu lebar */
        }

        .form-header {
            margin-bottom: 3rem;
        }

        .form-title {
            font-size: 2rem;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 0.5rem;
        }

        .form-subtitle {
            color: #64748b;
            font-size: 1rem;
        }

        /* -- Input Floating Label Premium -- */
        .form-floating {
            margin-bottom: 1.5rem;
        }

        .form-floating>.form-control {
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            height: 60px;
            padding: 1rem 1.25rem;
            font-size: 1rem;
            color: #1e293b;
            background-color: #f8fafc;
            transition: all 0.2s ease-in-out;
        }

        .form-floating>.form-control:focus {
            border-color: #0f172a;
            box-shadow: 0 0 0 4px rgba(15, 23, 42, 0.05);
            background-color: #ffffff;
        }

        .form-floating>label {
            padding: 1rem 1.25rem;
            color: #64748b;
            font-weight: 500;
        }

        .form-floating>.form-control:focus~label,
        .form-floating>.form-control:not(:placeholder-shown)~label {
            color: #0f172a;
            transform: scale(0.85) translateY(-0.75rem) translateX(0.15rem);
            background-color: transparent;
        }

        /* Password Toggle Eye Icon */
        .password-container {
            position: relative;
        }

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 1.25rem;
            transform: translateY(-50%);
            cursor: pointer;
            color: #94a3b8;
            font-size: 1.2rem;
            z-index: 10;
            transition: color 0.2s;
        }

        .toggle-password:hover {
            color: #0f172a;
        }

        /* Checkbox Custom */
        .form-check {
            display: flex;
            align-items: center;
        }

        .form-check-input {
            width: 1.2em;
            height: 1.2em;
            margin-top: 0;
            cursor: pointer;
            border-color: #cbd5e1;
        }

        .form-check-input:checked {
            background-color: #0f172a;
            border-color: #0f172a;
        }

        .form-check-label {
            font-size: 0.95rem;
            color: #475569;
            cursor: pointer;
            padding-top: 2px;
        }

        /* Tombol Premium */
        .btn-premium {
            background-color: #0f172a;
            /* Biru dongker pekat / hampir hitam */
            color: #ffffff;
            border: none;
            height: 55px;
            border-radius: 8px;
            font-size: 1.05rem;
            font-weight: 600;
            width: 100%;
            margin-top: 1rem;
            transition: all 0.3s ease;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
        }

        .btn-premium:hover {
            background-color: #1e293b;
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.3);
        }

        /* -- Dark Mode Adjustments -- */
        html[data-bs-theme="dark"] .premium-form-panel {
            background-color: #0b1120;
        }

        html[data-bs-theme="dark"] .form-title {
            color: #f8fafc;
        }

        html[data-bs-theme="dark"] .form-floating>.form-control {
            background-color: #1e293b;
            border-color: #334155;
            color: #f8fafc;
        }

        html[data-bs-theme="dark"] .form-floating>.form-control:focus {
            background-color: #0f172a;
            border-color: #64748b;
        }

        html[data-bs-theme="dark"] .btn-premium {
            background-color: #eab308;
            color: #000;
        }

        /* Tombol jadi emas di dark mode */
        html[data-bs-theme="dark"] .btn-premium:hover {
            background-color: #facc15;
        }

        /* -- Responsivitas -- */
        @media (max-width: 992px) {
            .premium-bg-panel {
                display: none !important;
            }

            .premium-form-panel {
                padding: 2rem;
            }
        }
    </style>
</head>

<body>
    <script src="/mazer/assets/static/js/initTheme.js"></script>
    <div id="auth">

        <div class="row h-100">
            <div class="col-lg-7 d-none d-lg-flex premium-bg-panel">
                <div class="brand-logo">
                    <img src="/img/logo/logo.png" alt="LCL Logo">
                </div>

                <div class="brand-messaging">
                    <h1 class="hero-title">Plant & Logistics<br>Stock System.</h1>
                    <p class="hero-subtitle">Platform manajemen inventaris terintegrasi untuk efisiensi operasional dan
                        akurasi data logistik PT. Lematang Coal Lestari.</p>
                </div>

                <div class="footer-brand">
                    &copy; 2026 LCL System. All rights reserved.
                </div>
            </div>

            <div class="col-lg-5 col-12 premium-form-panel">
                <div class="form-wrapper">

                    <div class="form-header">
                        <h2 class="form-title">Welcome Back</h2>
                        <p class="form-subtitle">Silakan masukkan kredensial Anda untuk melanjutkan.</p>
                    </div>

                    <form action="{{ route('login.store') }}" method="POST">
                        @csrf

                        <div class="form-floating">
                            <input type="email" class="form-control" id="email" name="email"
                                value="{{ old('email') }}" placeholder="name@example.com" required>
                            <label for="email">Alamat Email</label>
                        </div>

                        <div class="form-floating password-container">
                            <input type="password" class="form-control" id="password" name="password"
                                value="{{ old('password') }}" placeholder="Password" required>
                            <label for="password">Kata Sandi</label>
                            <i class="bi bi-eye-slash toggle-password" id="togglePassword"></i>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-4 mt-2">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="rememberMe">
                                <label class="form-check-label" for="rememberMe">
                                    Ingat perangkat ini
                                </label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-premium">
                            Log In <i class="bi bi-arrow-right-short" style="font-size: 1.5rem; margin-left: -5px;"></i>
                        </button>
                    </form>

                </div>
            </div>
        </div>

    </div>

    {{-- Script untuk Show/Hide Password --}}
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const togglePassword = document.querySelector('#togglePassword');
            const password = document.querySelector('#password');

            if (togglePassword && password) {
                togglePassword.addEventListener('click', function(e) {
                    // Toggle type input
                    const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
                    password.setAttribute('type', type);

                    // Toggle icon
                    this.classList.toggle('bi-eye');
                    this.classList.toggle('bi-eye-slash');
                });
            }
        });
    </script>

    {{-- Toastify --}}
    <script src="/mazer/assets/extensions/toastify-js/src/toastify.js"></script>
    @if (session()->has('warning'))
        <script>
            Toastify({
                text: "{{ session('warning') }}",
                duration: 3000,
                close: true,
                gravity: "top",
                position: "right",
                style: {
                    background: "#0f172a",
                    /* Warna gelap premium untuk notifikasi */
                    color: "#eab308",
                    /* Teks kuning/emas */
                    boxShadow: "0 10px 15px -3px rgba(0,0,0,0.2)",
                    borderRadius: "6px",
                    borderLeft: "4px solid #eab308"
                }
            }).showToast();
        </script>
    @endif

</body>

</html>
