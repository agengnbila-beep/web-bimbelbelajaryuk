{{-- resources/views/auth/login-register.blade.php --}}
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Login & Register</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- FONT --}}
    <link href="https://fonts.googleapis.com/css?family=Poppins:400,500,600,700&display=swap" rel="stylesheet">

    {{-- SWEETALERT --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        html,
        body {
            min-height: 100vh;
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: #ffffff;
            padding: 20px 0;
        }

        .brand-box {
            text-align: center;
            margin-bottom: 20px;
        }

        .brand-logo {
            width: 500px;
            max-width: 90%;
            height: auto;
        }

        .wrapper {
            overflow: hidden;
            width: 100%;
            max-width: 390px;
            background: #fff;
            padding: 30px 30px 24px;
            border-radius: 40px;
            box-shadow: 0 5px 60px rgba(0, 0, 0, 0.10);
            position: relative;
        }

        .wrapper .title-text {
            display: flex;
            width: 200%;
        }

        .wrapper .title {
            width: 50%;
            font-size: 35px;
            font-weight: 600;
            text-align: center;
            transition: 0.6s;
        }

        .wrapper .slide-controls {
            position: relative;
            display: flex;
            height: 50px;
            width: 100%;
            margin: 30px 0 10px 0;
            border: 1px solid lightgrey;
            border-radius: 15px;
        }

        .slide-controls .slide {
            height: 100%;
            width: 100%;
            color: #fff;
            font-size: 18px;
            font-weight: 500;
            text-align: center;
            line-height: 48px;
            cursor: pointer;
            z-index: 1;
        }

        .slide-controls label.signup {
            color: #000;
        }

        .slide-controls .slider-tab {
            position: absolute;
            top: 0;
            left: 0;
            height: 100%;
            width: 50%;
            border-radius: 15px;
            background: rgb(197, 11, 214);
            transition: 0.6s;
        }

        input[type="radio"] {
            display: none;
        }

        #signup:checked~.slider-tab {
            left: 50%;
        }

        #signup:checked~label.signup {
            color: #fff;
        }

        #signup:checked~label.login {
            color: #000;
        }

        .wrapper .form-container {
            width: 100%;
            overflow: hidden;
            height: auto;
        }

        .form-container .form-inner {
            display: flex;
            width: 200%;
            align-items: flex-start;
        }

        .form-container .form-inner form {
            width: 50%;
            transition: 0.6s;
        }

        .form-inner form .field {
            height: 50px;
            width: 100%;
            margin-top: 20px;
            position: relative;
        }

        .form-inner form .field input {
            height: 100%;
            width: 100%;
            padding: 0 15px;
            border-radius: 15px;
            border: 1px solid lightgrey;
            font-size: 17px;
            outline: none;
            background: #fff;
        }

        .form-inner form .field input:focus {
            border-color: #b209d4;
            box-shadow: 0 0 0 2px rgba(178, 9, 212, 0.08);
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper input {
            padding-right: 45px !important;
        }

        .toggle-password {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            font-size: 16px;
            user-select: none;
            color: #666;
            z-index: 2;
            line-height: 1;
        }

        .toggle-password:hover {
            color: #b209d4;
        }

        form .btn {
            height: 50px;
            width: 100%;
            border-radius: 15px;
            overflow: hidden;
            margin-top: 20px;
        }

        form .btn .btn-layer {
            height: 100%;
            width: 300%;
            position: absolute;
            left: -100%;
            background: rgb(197, 11, 214);
            border-radius: 15px;
            transition: 0.4s;
        }

        form .btn:hover .btn-layer {
            left: 0;
        }

        form .btn input[type="submit"] {
            height: 100%;
            width: 100%;
            background: rgb(197, 11, 214);
            border: none;
            color: #fff;
            border-radius: 15px;
            font-size: 20px;
            cursor: pointer;
        }

        .signup-link {
            text-align: center;
            margin-top: 18px;
            font-size: 14px;
        }

        .signup-link a {
            color: #a600e7;
            text-decoration: none;
            font-weight: 500;
        }

        .help-btn {
            position: absolute;
            top: 15px;
            right: 20px;
            width: 30px;
            height: 30px;
            background: #c50bd6;
            color: white;
            font-weight: bold;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 18px;
        }

        .help-btn:hover {
            background: #a000b5;
        }

        @media (max-width: 480px) {
            .wrapper {
                max-width: 92%;
                padding: 24px 20px 20px;
                border-radius: 28px;
            }

            .wrapper .title {
                font-size: 28px;
            }

            .slide-controls .slide {
                font-size: 16px;
            }

            .form-inner form .field input {
                font-size: 16px;
            }

            form .btn input[type="submit"] {
                font-size: 18px;
            }
        }
    </style>
</head>

<body>

    <div class="brand-box">
        <img src="{{ asset('bimbel1.png') }}" class="brand-logo" alt="Logo Bimbel">
    </div>

    <div class="wrapper">
        <div class="help-btn" onclick="showTutorial()">?</div>

        <div class="title-text">
            <div class="title login">Login Form</div>
            <div class="title signup">Register Form</div>
        </div>

        <div class="form-container">

            <div class="slide-controls">
                <input type="radio" name="slide" id="login" checked>
                <input type="radio" name="slide" id="signup">

                <label for="login" class="slide login">Login</label>
                <label for="signup" class="slide signup">Register</label>

                <div class="slider-tab"></div>
            </div>

            <div class="form-inner">

                {{-- LOGIN --}}
                <form method="POST" action="{{ route('login') }}" class="login">
                    @csrf

                    <div class="field">
                        <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
                    </div>

                    <div class="field password-wrapper">
                        <input type="password" id="login_password" name="password" placeholder="Password" required>
                        <span class="toggle-password" onclick="togglePassword('login_password', this)">👁</span>
                    </div>

                    <div class="field btn">
                        <input type="submit" value="Login">
                    </div>
                </form>

                {{-- REGISTER --}}
                <form method="POST" action="{{ route('register') }}" class="signup">
                    @csrf

                    <div class="field">
                        <input type="text" name="name" placeholder="Nama lengkap" required>
                    </div>

                    <div class="field">
                        <input type="email" name="email" placeholder="Email" required>
                    </div>

                    <div class="field password-wrapper">
                        <input type="password" id="password" name="password" placeholder="Password" required>
                        <span class="toggle-password" onclick="togglePassword('password', this)">👁</span>
                    </div>

                    <div class="field password-wrapper">
                        <input type="password" id="password_confirmation" name="password_confirmation"
                            placeholder="Confirm password" required>
                        <span class="toggle-password" onclick="togglePassword('password_confirmation', this)">👁</span>
                    </div>

                    <div class="field btn">
                        <input type="submit" value="Register">
                    </div>

                </form>

            </div>
        </div>
    </div>

    <script>
        const loginText = document.querySelector(".title-text .login");
        const loginForm = document.querySelector("form.login");
        const loginBtn = document.querySelector("label.login");
        const signupBtn = document.querySelector("label.signup");

        signupBtn.onclick = (() => {
            loginForm.style.marginLeft = "-50%";
            loginText.style.marginLeft = "-50%";
        });

        loginBtn.onclick = (() => {
            loginForm.style.marginLeft = "0%";
            loginText.style.marginLeft = "0%";
        });

        function showTutorial() {

            Swal.fire({
                title: 'Tutorial Login & Register',
                html: `
<b>Login</b><br>
1. Masukkan email yang sudah terdaftar<br>
2. Masukkan password akun<br>
3. Klik tombol Login<br><br>

<b>Register</b><br>
1. Isi nama lengkap<br>
2. Masukkan email aktif<br>
3. Buat password<br>
4. Konfirmasi password<br>
5. Klik tombol Register
`,
                icon: 'info',
                confirmButtonColor: '#c50bd6'
            })

        }
    </script>

    {{-- NOTIFIKASI --}}

    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: "{{ session('success') }}",
                timer: 2000,
                showConfirmButton: false
            });
        </script>
    @endif

    @if (session('error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: "{{ session('error') }}",
                confirmButtonColor: '#b209d4'
            });
        </script>
    @endif

    @if ($errors->any())
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: "{{ $errors->first() }}",
                confirmButtonColor: '#b209d4'
            });
        </script>
    @endif
    <script>
        function togglePassword(id, icon) {
            const input = document.getElementById(id);
            if (!input) return;

            if (input.type === 'password') {
                input.type = 'text';
                icon.textContent = '🙈';
            } else {
                input.type = 'password';
                icon.textContent = '👁';
            }
        }
    </script>
</body>

</html>
