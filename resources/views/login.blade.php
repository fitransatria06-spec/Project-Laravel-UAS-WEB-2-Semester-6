<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - CV Kesatria Bangkit</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        body {
            position: relative;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 24px;
            background: linear-gradient(135deg, #ea580c 0%, #d97706 38%, #65a30d 72%, #15803d 100%);
            overflow-x: hidden;
        }

        /* Ornamen SVG Latar Belakang */
        .bg-pattern {
            position: fixed;
            inset: 0;
            width: 100%;
            height: 100%;
            opacity: 0.14;
            pointer-events: none;
            z-index: 0;
        }

        /* Kartu Login Tunggal di Tengah */
        .login-card {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 400px;
            background-color: #ffffff;
            padding: 36px 30px;
            border-radius: 20px;
            box-shadow: 0 20px 45px rgba(15, 23, 42, 0.22);
        }

        /* Animasi getar saat gagal login */
        .login-card.shake {
            animation: shakeAnim 0.35s ease-in-out;
        }
        @keyframes shakeAnim {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-6px); }
            50% { transform: translateX(6px); }
            75% { transform: translateX(-4px); }
        }

        .card-header {
            text-align: center;
            margin-bottom: 24px;
        }
        .badge-inventaris {
            display: inline-block;
            background-color: #fef3c7;
            color: #78350f;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            padding: 5px 14px;
            border-radius: 9999px;
            margin-bottom: 12px;
        }
        .card-header h1 {
            font-size: 20px;
            line-height: 1.35;
            font-weight: 800;
            color: #0f172a;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            margin-bottom: 6px;
        }
        .card-header p {
            font-size: 13px;
            color: #64748b;
        }

        .form-group {
            margin-bottom: 18px;
        }
        .form-group label {
            display: block;
            font-size: 13.5px;
            font-weight: 600;
            color: #0f172a;
            margin-bottom: 7px;
        }
        .form-group input {
            width: 100%;
            padding: 11px 18px;
            border: 1.5px solid #cbd5e1;
            border-radius: 9999px;
            font-size: 14px;
            color: #0f172a;
            background-color: #f1f5f9;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s, background-color 0.2s;
        }
        .form-group input:focus {
            background-color: #ffffff;
            border-color: #16a34a;
            box-shadow: 0 0 0 3px rgba(22, 163, 74, 0.14);
        }

        /* Status error (hanya aktif saat login gagal) */
        .form-group input.is-invalid {
            border-color: #dc2626;
            background-color: #fef2f2;
            box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.12);
        }
        .field-error {
            display: block;
            margin-top: 6px;
            padding-left: 14px;
            font-size: 12.5px;
            font-weight: 500;
            color: #dc2626;
        }

        /* Input Password + Ikon Mata */
        .password-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }
        .password-wrapper input {
            padding-right: 46px;
        }
        .toggle-password {
            position: absolute;
            right: 14px;
            background: transparent;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #64748b;
            padding: 4px;
            border-radius: 9999px;
            transition: color 0.2s;
        }
        .toggle-password:hover {
            color: #0f172a;
        }
        .toggle-password svg {
            width: 19px;
            height: 19px;
        }

        /* Tombol Login Gradien */
        .btn-login {
            width: 100%;
            padding: 12px;
            margin-top: 6px;
            background: linear-gradient(90deg, #ea580c 0%, #65a30d 55%, #16a34a 100%);
            color: #ffffff;
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 0.4px;
            border: none;
            border-radius: 9999px;
            cursor: pointer;
            box-shadow: 0 8px 20px rgba(22, 163, 74, 0.22);
            transition: filter 0.2s, transform 0.15s;
        }
        .btn-login:hover {
            filter: brightness(1.05);
        }
        .btn-login:active {
            transform: scale(0.99);
        }
    </style>
</head>
<body>

    <svg class="bg-pattern" viewBox="0 0 800 600" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M90 80L150 45L210 80V150L150 185L90 150V80Z" stroke="white" stroke-width="4"/>
        <path d="M90 80L150 115L210 80M150 115V185" stroke="white" stroke-width="4"/>
        <circle cx="195" cy="225" r="28" stroke="white" stroke-width="4"/>
        <circle cx="195" cy="225" r="12" stroke="white" stroke-width="4"/>
        <path d="M610 95L665 63L720 95V159L665 191L610 159V95Z" stroke="white" stroke-width="4"/>
        <path d="M610 95L665 127L720 95M665 127V191" stroke="white" stroke-width="4"/>
        <path d="M560 430L630 390L700 430V510L630 550L560 510V430Z" stroke="white" stroke-width="4"/>
        <path d="M560 430L630 470L700 430M630 470V550" stroke="white" stroke-width="4"/>
        <path d="M95 450L155 415L215 450V520L155 555L95 520V450Z" stroke="white" stroke-width="4"/>
        <path d="M95 450L155 485L215 450M155 485V555" stroke="white" stroke-width="4"/>
    </svg>

    <div class="login-card @error('email') shake @enderror">
        <div class="card-header">
            <span class="badge-inventaris">SISTEM INVENTARIS</span>
            <h1>SELAMAT DATANG DI CV KESATRIA BANGKIT</h1>
            <p>Silakan masuk untuk mengelola data barang</p>
        </div>

        <form action="{{ route('login.proses') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    class="@error('email') is-invalid @enderror"
                    required
                    autofocus
                >
                @error('email')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="password-wrapper">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="@error('email') is-invalid @enderror"
                        required
                    >
                    <button
                        type="button"
                        class="toggle-password"
                        id="togglePassword"
                        aria-label="Tampilkan atau sembunyikan password"
                        title="Lihat / Sembunyikan Password"
                    >
                        <svg id="iconEyeOpen" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <svg id="iconEyeClosed" style="display: none;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                        </svg>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn-login">Login</button>
        </form>
    </div>

    <script>
        const togglePasswordBtn = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const iconEyeOpen = document.getElementById('iconEyeOpen');
        const iconEyeClosed = document.getElementById('iconEyeClosed');

        togglePasswordBtn.addEventListener('click', function () {
            const isPassword = passwordInput.getAttribute('type') === 'password';
            passwordInput.setAttribute('type', isPassword ? 'text' : 'password');

            if (isPassword) {
                iconEyeOpen.style.display = 'none';
                iconEyeClosed.style.display = 'block';
            } else {
                iconEyeOpen.style.display = 'block';
                iconEyeClosed.style.display = 'none';
            }
        });
    </script>

</body>
</html>