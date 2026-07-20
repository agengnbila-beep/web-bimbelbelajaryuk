{{-- resources/views/auth/login-register.blade.php --}}
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Login & Register</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- FONT --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #71b7e6, #9b59b6);
        }

        .wrapper {
            position: relative;
            max-width: 430px;
            width: 100%;
            background: #fff;
            padding: 34px;
            border-radius: 6px;
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.2);
            overflow: hidden;
        }

        .wrapper .title-text {
            display: flex;
            width: 200%;
        }

        .wrapper .title {
            width: 50%;
            font-size: 26px;
            font-weight: 600;
            text-align: center;
            transition: all 0.6s ease;
        }

        .title-text .login {
            /* posisi awal */
        }

        .title-text .signup {
            /* teks signup geser nanti lewat JS */
        }

        .form-container {
            width: 100%;
            overflow: hidden;
        }

        .slide-controls {
            position: relative;
            display: flex;
            height: 50px;
            width: 100%;
            border-radius: 5px;
            overflow: hidden;
            margin: 30px 0 10px 0;
            justify-content: space-between;
            border: 1px solid lightgrey;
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
            transition: all 0.6s ease;
        }

        .slide-controls label.signup {
            color: #000;
        }

        .slide-controls .slider-tab {
            position: absolute;
            height: 100%;
            width: 50%;
            left: 0;
            z-index: 0;
            border-radius: 5px;
            background: linear-gradient(135deg, #71b7e6, #9b59b6);
            transition: all 0.6s ease;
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

        #login:checked~label.login {
            color: #fff;
        }

        #login:checked~label.signup {
            color: #000;
        }

        .form-inner {
            display: flex;
            width: 200%;
            transition: all 0.6s ease;
        }

        .form-inner form {
            width: 50%;
        }

        .field {
            height: 50px;
            width: 100%;
            margin-top: 20px;
        }

        .field input {
            height: 100%;
            width: 100%;
            outline: none;
            padding-left: 15px;
            border-radius: 5px;
            border: 1px solid lightgrey;
            border-bottom-width: 2px;
            font-size: 17px;
            transition: all 0.3s ease;
        }

        .field input:focus {
            border-color: #9b59b6;
        }

        .pass-link,
        .signup-link {
            margin-top: 10px;
            text-align: left;
        }

        .pass-link a,
        .signup-link a {
            color: #9b59b6;
            text-decoration: none;
        }

        .pass-link a:hover,
        .signup-link a:hover {
            text-decoration: underline;
        }

        .btn {
            height: 50px;
            width: 100%;
            margin-top: 30px;
        }

        .btn input {
            height: 100%;
            width: 100%;
            border: none;
            color: #fff;
            font-size: 18px;
            font-weight: 500;
            cursor: pointer;
            border-radius: 5px;
            background: linear-gradient(135deg, #71b7e6, #9b59b6);
            transition: all 0.3s ease;
        }

        .btn input:hover {
            filter: brightness(0.95);
        }

        .alert-errors {
            margin-top: 10px;
            padding: 10px 14px;
            border-radius: 4px;
            background: #ffe6e6;
            color: #b30000;
            font-size: 13px;
        }

        .alert-errors ul {
            padding-left: 18px;
        }
    </style>
</head>

<body>

    <div class="wrapper">
        <div class="title-text">
            <div class="title login">Login Form</div>
            <div class="title signup">Register Form</div>
        </div>

        {{-- TAMPILKAN ERROR VALIDASI --}}
        @if ($errors->any())
            <div class="alert-errors">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="form-container">
            <div class="slide-controls">
                <input type="radio" name="slide" id="login" checked>
                <input type="radio" name="slide" id="signup">
                <label for="login" class="slide login">Login</label>
                <label for="signup" class="slide signup">Register</label>
                <div class="slider-tab"></div>
            </div>

            <div class="form-inner">
                {{-- FORM LOGIN --}}
                <form method="POST" action="{{ route('login') }}" class="login">
                    @csrf
                    <div class="field">
                        <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required
                            autofocus>
                    </div>
                    <div class="field">
                        <input type="password" name="password" placeholder="Password" required>
                    </div>

                    {{-- remember me optional --}}
                    <div class="field" style="display:flex;align-items:center;margin-top:10px;">
                        <input type="checkbox" name="remember" id="remember"
                            style="width:auto;height:auto;margin-right:6px;">
                        <label for="remember" style="font-size:14px;">Remember me</label>
                    </div>

                    @if (Route::has('password.request'))
                        <div class="pass-link">
                            <a href="{{ route('password.request') }}">Lupa password?</a>
                        </div>
                    @endif

                    <div class="btn">
                        <input type="submit" value="Login">
                    </div>

                    <div class="signup-link">
                        Belum punya akun?
                        <a href="#" id="toSignup">Register sekarang</a>
                    </div>
                </form>

                {{-- FORM REGISTER --}}
                <form method="POST" action="{{ route('register') }}" class="signup">
                    @csrf
                    <div class="field">
                        <input type="text" name="name" placeholder="Nama lengkap" value="{{ old('name') }}"
                            required>
                    </div>
                    <div class="field">
                        <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
                    </div>
                    <div class="field">
                        <input type="password" name="password" placeholder="Password" required>
                    </div>
                    <div class="field">
                        <input type="password" name="password_confirmation" placeholder="Konfirmasi password" required>
                    </div>

                    <div class="field btn">

                        <div class="btn-layer"></div>

                        <input type="submit" value="Register">

                    </div>

                    <div class="signup-link">
                        Sudah punya akun?
                        <a href="#" id="toLogin">Login di sini</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        const loginText = document.querySelector(".title-text .login");
        const signupText = document.querySelector(".title-text .signup");
        const loginForm = document.querySelector("form.login");
        const signupForm = document.querySelector("form.signup");
        const loginRadio = document.getElementById("login");
        const signupRadio = document.getElementById("signup");
        const toSignup = document.getElementById("toSignup");
        const toLogin = document.getElementById("toLogin");

        // pindah ke signup
        signupRadio.onclick = () => {
            document.querySelector(".form-inner").style.marginLeft = "-50%";
            loginText.style.marginLeft = "-50%";
        };

        // pindah ke login
        loginRadio.onclick = () => {
            document.querySelector(".form-inner").style.marginLeft = "0%";
            loginText.style.marginLeft = "0%";
        };

        // link di bawah form
        if (toSignup) {
            toSignup.onclick = (e) => {
                e.preventDefault();
                signupRadio.checked = true;
                signupRadio.onclick();
            };
        }
        if (toLogin) {
            toLogin.onclick = (e) => {
                e.preventDefault();
                loginRadio.checked = true;
                loginRadio.onclick();
            };
        }
    </script>

</body>

</html>
