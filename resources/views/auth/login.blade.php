<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | SKUL Attendance System</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            margin: 0;
            min-height: 100vh;
            background: #f5f3f1;
            font-family: 'Inter', sans-serif;
        }

        .login-background {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 35px 20px;
            background:
                radial-gradient(circle at 10% 10%, rgba(112,45,64,.09), transparent 30%),
                radial-gradient(circle at 90% 90%, rgba(230,125,57,.10), transparent 30%),
                #f5f3f1;
        }

        .login-card {
            width: 100%;
            max-width: 430px;
            background: #ffffff;
            padding: 42px;
            border-radius: 18px;
            border: 1px solid #eee8e5;
            box-shadow:
                0 2px 5px rgba(0,0,0,.02),
                0 15px 45px rgba(47,25,32,.09);
            animation: cardAppear .6s ease-out;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 34px;
        }

        .brand-icon {
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: #702d40;
            color: #fff;
            font-size: 21px;
            font-weight: 900;
        }

        .brand-name {
            color: #702d40;
            font-size: 24px;
            font-weight: 900;
            letter-spacing: -1px;
        }

        .brand-caption {
            color: #96888d;
            font-size: 10px;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-top: 2px;
        }

        .heading {
            color: #292326;
            font-size: 27px;
            font-weight: 800;
            letter-spacing: -.8px;
        }

        .subheading {
            color: #898086;
            font-size: 13px;
            margin-top: 8px;
            line-height: 1.7;
        }

        .form-fields {
            margin-top: 30px;
        }

        .field-group {
            margin-bottom: 22px;
        }

        .field-label {
            display: block;
            color: #44383d;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        .field-input {
            width: 100%;
            height: 46px;
            padding: 0 14px;
            border: 1px solid #e8e2e4;
            border-radius: 8px;
            background: #faf9f8;
            color: #30262b;
            font-size: 13px;
            outline: none;
            transition: .25s ease;
        }

        .field-input:focus {
            background: #fff;
            border-color: #a64c5d;
            box-shadow: 0 0 0 3px rgba(112,45,64,.09);
        }

        .field-input::placeholder {
            color: #b5aaae;
        }

        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-top: 3px;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #777076;
            font-size: 12px;
            cursor: pointer;
        }

        .remember input {
            accent-color: #702d40;
            width: 14px;
            height: 14px;
        }

        .forgot-link {
            color: #9b4658;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
        }

        .forgot-link:hover {
            color: #df813f;
        }

        .login-button {
            position: relative;
            overflow: hidden;
            width: 100%;
            height: 46px;
            margin-top: 27px;
            border: none;
            border-radius: 8px;
            background: linear-gradient(110deg, #702d40, #49212f);
            color: #fff;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: .7px;
            cursor: pointer;
            transition: .3s ease;
        }

        .login-button::after {
            content: "";
            position: absolute;
            left: 10%;
            bottom: 0;
            width: 80%;
            height: 2px;
            background: linear-gradient(
                90deg,
                transparent,
                #f5a15e,
                transparent
            );
            opacity: 0;
            transition: .4s ease;
        }

        .login-button:hover {
            background: linear-gradient(110deg, #8c394e, #622b3d);
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(112,45,64,.2);
        }

        .login-button:hover::after {
            opacity: 1;
        }

        .divider {
            height: 1px;
            margin: 30px 0 20px;
            background: linear-gradient(
                90deg,
                transparent,
                #e8e1e3,
                transparent
            );
        }

        .footer {
            text-align: center;
            color: #aaa0a4;
            font-size: 10px;
            line-height: 1.7;
        }

        .footer strong {
            color: #702d40;
        }

        @keyframes cardAppear {
            from {
                opacity: 0;
                transform: translateY(15px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 30px 24px;
            }

            .heading {
                font-size: 24px;
            }
        }
    </style>
</head>

<body>

    <main class="login-background">

        <section class="login-card">

            <!-- Brand -->
            <div class="brand">
                <div class="brand-icon">S.</div>

                <div>
                    <div class="brand-name">SKUL.</div>
                    <div class="brand-caption">
                        Attendance Management System
                    </div>
                </div>
            </div>

            <!-- Heading -->
            <h1 class="heading">Welcome back</h1>

            <p class="subheading">
                Sign in to your account to continue to your dashboard.
            </p>

            <!-- Session Status -->
            <x-auth-session-status
                class="mt-5"
                :status="session('status')"
            />

            <!-- Login Form -->
            <form method="POST" action="{{ route('login') }}" class="form-fields">
                @csrf

                <!-- Email -->
                <div class="field-group">
                    <label for="email" class="field-label">
                        Email address
                    </label>

                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        class="field-input"
                        placeholder="name@example.com"
                        required
                        autofocus
                        autocomplete="username"
                    >

                    <x-input-error
                        :messages="$errors->get('email')"
                        class="mt-2"
                    />
                </div>

                <!-- Password -->
                <div class="field-group">
                    <label for="password" class="field-label">
                        Password
                    </label>

                    <input
                        id="password"
                        type="password"
                        name="password"
                        class="field-input"
                        placeholder="Enter your password"
                        required
                        autocomplete="current-password"
                    >

                    <x-input-error
                        :messages="$errors->get('password')"
                        class="mt-2"
                    />
                </div>

                <!-- Options -->
                <div class="form-options">

                    <label for="remember_me" class="remember">
                        <input
                            id="remember_me"
                            type="checkbox"
                            name="remember"
                        >
                        <span>Remember me</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a
                            href="{{ route('password.request') }}"
                            class="forgot-link"
                        >
                            Forgot password?
                        </a>
                    @endif

                </div>

                <!-- Submit -->
                <button type="submit" class="login-button">
                    SIGN IN TO SKUL &nbsp; →
                </button>

            </form>

            <div class="divider"></div>

            <footer class="footer">
                © {{ date('Y') }} <strong>SKUL.</strong>
                Attendance Management System.
                <br>
                All rights reserved.
            </footer>

        </section>

    </main>

</body>
</html>
