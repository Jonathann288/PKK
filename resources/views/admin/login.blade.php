<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - PKK</title>
    <link rel="icon" href="{{ asset('images/logoPKK2.png') }}" type="image/png">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --primary: #36a9dd;
            --primary-dark: #2a8bc0;
            --secondary: #f97316;
            --dark: #111827;
            --light: #f9fafb;
            --gray: #6b7280;
            --gray-light: #e5e7eb;s
            --success: #10b981;
            --error: #ef4444;
            --shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
            --shadow-lg: 0 20px 50px rgba(0, 0, 0, 0.15);
        }

        body {
            font-family: 'Poppins', sans-serif;
            height: 100vh;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }

        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 20% 50%, rgba(54, 169, 221, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(249, 115, 22, 0.08) 0%, transparent 50%);
            z-index: -1;
        }

        .login-container {
            width: 1000px;
            max-width: 95%;
            background: #fff;
            border-radius: 100px 0 100px 0;
            overflow: hidden;
            display: flex;
            box-shadow: var(--shadow-lg);
            position: relative;
            transition: transform 0.3s ease;
        }

        .login-container:hover {
            transform: translateY(-5px);
        }

        .login-left {
            flex: 1;
            background:
                linear-gradient(rgba(0, 0, 0, 0), rgba(0, 0, 0, 0)),
                url('images/heroPKK.png') center/cover no-repeat;
            border-radius: 100px 0 100px 0;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 50px 40px;
            color: #fff;
        }

        .logo-container {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 30px;
        }

        .logo-icon {
            width: 50px;
            height: 50px;
            background: var(--primary);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            box-shadow: 0 5px 15px rgba(54, 169, 221, 0.4);
        }

        .logo-text h1 {
            font-size: 22px;
            margin-bottom: 5px;
        }

        .logo-text p {
            font-size: 13px;
            opacity: 0.9;
        }

        .login-left-content h2 {
            font-size: 36px;
            margin-bottom: 20px;
            line-height: 1.2;
            background: linear-gradient(to right, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .login-left-content p {
            font-size: 16px;
            line-height: 1.7;
            opacity: 0.9;
            margin-bottom: 30px;
        }

        .features-list {
            list-style: none;
            margin-top: 40px;
        }

        .features-list li {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            font-size: 15px;
        }

        .features-list i {
            background: var(--primary);
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            font-size: 14px;
        }

        .login-right {
            flex: 1;
            padding: 60px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
        }

        .login-right h2 {
            margin-bottom: 10px;
            font-size: 32px;
            color: var(--dark);
            font-weight: 700;
        }

        .login-subtitle {
            color: var(--gray);
            margin-bottom: 40px;
            font-size: 15px;
        }

        .form-group {
            margin-bottom: 25px;
            position: relative;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            margin-bottom: 8px;
            color: var(--dark);
            font-weight: 500;
        }

        .input-with-icon {
            position: relative;
        }

        .input-with-icon i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray);
            font-size: 18px;
        }

        .form-group input {
            width: 100%;
            padding: 16px 16px 16px 50px;
            border-radius: 12px;
            border: 2px solid var(--gray-light);
            outline: none;
            font-size: 15px;
            transition: all 0.3s ease;
            background-color: #fff;
        }

        .form-group input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(54, 169, 221, 0.2);
        }

        .form-group input:focus+.input-icon {
            color: var(--primary);
        }

        .password-toggle {
            position: absolute;
            right: 55px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--gray);
            cursor: pointer;
            font-size: 18px;
        }

        .remember-forgot {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            color: var(--dark);
        }

        .remember-me input {
            width: 18px;
            height: 18px;
            accent-color: var(--primary);
        }

        .forgot-password {
            color: var(--primary);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: color 0.3s;
        }

        .forgot-password:hover {
            color: var(--primary-dark);
            text-decoration: underline;
        }

        .btn-login {
            width: 100%;
            padding: 16px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(to right, var(--primary), var(--primary-dark));
            color: #fff;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(54, 169, 221, 0.4);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-login:hover {
            background: linear-gradient(to right, var(--primary-dark), #1e6fa8);
            box-shadow: 0 8px 20px rgba(54, 169, 221, 0.5);
            transform: translateY(-2px);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .footer-text {
            margin-top: 40px;
            text-align: center;
            font-size: 13px;
            color: var(--gray);
            border-top: 1px solid var(--gray-light);
            padding-top: 20px;
        }

        .footer-text span {
            color: var(--primary);
            font-weight: 600;
        }

        .decoration-element {
            position: absolute;
            width: 200px;
            height: 200px;
            border-radius: 50%;
            background: linear-gradient(135deg, rgba(54, 169, 221, 0.1), rgba(249, 115, 22, 0.05));
            z-index: -1;
        }

        .decoration-1 {
            top: -80px;
            right: -80px;
        }

        .decoration-2 {
            bottom: -100px;
            left: -100px;
            width: 250px;
            height: 250px;
        }

        @media (max-width: 900px) {
            .login-container {
                flex-direction: column;
                width: 100%;
                max-width: 500px;
            }

            .login-left {
                padding: 40px 30px;
            }

            .login-right {
                padding: 50px 30px;
            }

            .decoration-element {
                display: none;
            }
        }

        @media (max-width: 480px) {
            .login-container {
                border-radius: 20px;
            }

            .login-left,
            .login-right {
                padding: 30px 25px;
            }

            .login-left-content h2 {
                font-size: 28px;
            }

            .login-right h2 {
                font-size: 26px;
            }

            .remember-forgot {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
        }

        .pulse-animation {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 5px 15px rgba(54, 169, 221, 0.4);
            }

            50% {
                box-shadow: 0 5px 25px rgba(54, 169, 221, 0.7);
            }

            100% {
                box-shadow: 0 5px 15px rgba(54, 169, 221, 0.4);
            }
        }

        /* === SNACKBAR === */
        .snackbar {
            position: fixed;
            top: 24px;
            right: 24px;
            min-width: 280px;
            max-width: 360px;
            background: #111827;
            color: #fff;
            padding: 14px 18px;
            border-radius: 12px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, .25);
            display: flex;
            align-items: center;
            gap: 12px;
            opacity: 0;
            pointer-events: none;
            transform: translateY(-20px);
            transition: all .35s ease;
            z-index: 9999;
            font-size: 14px;
        }

        .snackbar.show {
            opacity: 1;
            pointer-events: auto;
            transform: translateY(0);
        }

        .snackbar.success {
            background: linear-gradient(to right, #10b981, #059669);
        }

        .snackbar.error {
            background: linear-gradient(to right, #ef4444, #dc2626);
        }

        .snackbar i {
            font-size: 18px;
        }
    </style>
</head>

<body>

    <div class="login-container">
        <!-- LEFT SIDE -->
<div class="login-left">
    <div class="logo-container">
        <a href="{{ url('/') }}" title="Kembali ke Beranda">
            <img src="{{ asset('images/logoPKK2.png') }}" alt="Logo PKK" class="logo-clickable">
        </a>
    </div>
</div>


        <!-- RIGHT SIDE -->
        <div class="login-right">
            <div class="decoration-element decoration-1"></div>
            <div class="decoration-element decoration-2"></div>


            <form action="{{ route('login.post') }}" method="POST" id="loginForm">
                @csrf
                <div class="form-group">

                    <div class="input-with-icon">
                        <i class="fas fa-user"></i>
                        <input type="text" name="username" id="username" placeholder="Masukkan username" required>
                    </div>
                </div>

                <div class="form-group">

                    <div class="input-with-icon">
                        <i class="fas fa-lock"></i>
                        <input type="password" name="password" id="password" placeholder="Masukkan password" required>
                        <button type="button" class="password-toggle" id="togglePassword">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="form-group">
                    <div style="display:flex; align-items:center; gap:10px;">
                        <canvas id="captchaCanvas" width="200" height="40"
                            style="border-radius:8px; border:2px solid #e5e7eb;"></canvas>

                        <button type="button" id="refreshCaptcha"
                            style="border:none; background:none; cursor:pointer; font-size:18px;">
                            <i class="fas fa-rotate"></i>
                        </button>
                    </div>

                    <input type="text" id="captchaInput" placeholder="Masukkan kode di atas"
                        style="margin-top:10px; padding-left:16px;" required>
                </div>


                <button type="submit" class="btn-login pulse-animation">
                    <i class="fas fa-sign-in-alt"></i>
                    Masuk ke Dashboard
                </button>
            </form>

            <div class="footer-text">
                © 2025 <span>Pemberdayaan & Kesejahteraan Keluarga</span>
                <br>
                <span>All Rights Reserved.</span>
            </div>
        </div>
    </div>


    <script>
        let captchaCode = '';

        function generateCaptcha() {
            const canvas = document.getElementById('captchaCanvas');
            const ctx = canvas.getContext('2d');

            ctx.clearRect(0, 0, canvas.width, canvas.height);

            // Background
            ctx.fillStyle = '#f3f4f6';
            ctx.fillRect(0, 0, canvas.width, canvas.height);

            const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
            captchaCode = '';

            for (let i = 0; i < 5; i++) {
                captchaCode += chars.charAt(Math.floor(Math.random() * chars.length));
            }

            // Text (TANPA transform ekstrem)
            ctx.font = 'bold 26px Poppins';
            ctx.fillStyle = '#111827';
            ctx.textBaseline = 'middle';
            ctx.textAlign = 'center';
            ctx.fillText(captchaCode, canvas.width / 2, canvas.height / 2);

            // Noise garis
            for (let i = 0; i < 4; i++) {
                ctx.strokeStyle = '#9ca3af';
                ctx.beginPath();
                ctx.moveTo(Math.random() * canvas.width, Math.random() * canvas.height);
                ctx.lineTo(Math.random() * canvas.width, Math.random() * canvas.height);
                ctx.stroke();
            }
        }


        document.getElementById('refreshCaptcha').addEventListener('click', generateCaptcha);

        generateCaptcha();
    </script>

    <script>
        function showSnackbar(message, type = 'error') {
            const snackbar = document.getElementById('snackbar');
            const text = document.getElementById('snackbarText');

            snackbar.className = 'snackbar ' + type;
            text.innerText = message;

            snackbar.classList.add('show');

            setTimeout(() => {
                snackbar.classList.remove('show');
            }, 3000);
        }

    </script>



    <script>
        // Toggle password visibility
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const eyeIcon = togglePassword.querySelector('i');

        togglePassword.addEventListener('click', function () {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);

            // Toggle icon
            eyeIcon.classList.toggle('fa-eye');
            eyeIcon.classList.toggle('fa-eye-slash');
        });

        // Form submission simulation
        const loginForm = document.getElementById('loginForm');
        const loginButton = loginForm.querySelector('.btn-login');

        loginForm.addEventListener('submit', function (e) {
            e.preventDefault();

            const captchaInput = document.getElementById('captchaInput').value.trim();

            if (captchaInput.toUpperCase() !== captchaCode) {
                showSnackbar('Captcha salah!', 'error');
                generateCaptcha();
                return;
            }

            loginForm.submit();
        });

        // Add focus effect to inputs
        const inputs = document.querySelectorAll('input');
        inputs.forEach(input => {
            input.addEventListener('focus', function () {
                this.parentElement.parentElement.classList.add('focused');
            });

            input.addEventListener('blur', function () {
                this.parentElement.parentElement.classList.remove('focused');
            });
        });
    </script>

    <!-- Snackbar -->
    <div id="snackbar" class="snackbar">
        <i class="fas fa-circle-exclamation"></i>
        <span id="snackbarText"></span>
    </div>

    @if (session('error'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                showSnackbar("{{ session('error') }}", 'error');
            });
        </script>
    @endif

    @if ($errors->any())
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                showSnackbar("{{ $errors->first() }}", 'error');
            });
        </script>
    @endif


</body>

</html>