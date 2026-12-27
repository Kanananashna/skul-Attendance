<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Register | SKUL Attendance System</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            margin: 0;
            min-height: 100vh;
            background: #f5f3f1;
            font-family: 'Inter', sans-serif;
        }

        .register-background {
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

        .register-card {
            width: 100%;
            max-width: 450px;
            padding: 40px;
            background: #fff;
            border: 1px solid #eee8e5;
            border-radius: 18px;
            box-shadow:
                0 2px 5px rgba(0,0,0,.02),
                0 15px 45px rgba(47,25,32,.09);
            animation: cardAppear .6s ease-out;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 30px;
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
            margin-top: 27px;
        }

        .field-group {
            margin-bottom: 19px;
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

        .register-button {
            position: relative;
            overflow: hidden;
            width: 100%;
            height: 46px;
            margin-top: 8px;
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

        .register-button::after {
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

        .register-button:hover {
            background: linear-gradient(110deg, #8c394e, #622b3d);
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(112,45,64,.2);
        }

        .register-button:hover::after {
            opacity: 1;
        }

        .login-link {
            color: #9b4658;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            transition: .2s ease;
        }

        .login-link:hover {
            color: #df813f;
            text-decoration: underline;
        }

        .divider {
            height: 1px;
            margin: 27px 0 18px;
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
            .register-card {
                padding: 30px 24px;
            }

            .heading {
                font-size: 24px;
            }
        }
    </style>
</head>

<body>

    <main class="register-background">

        <section class="register-card">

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
            <h1 class="heading">Create Account</h1>

            <p class="subheading">
                Register your account to access the SKUL attendance management system.
            </p>

            <!-- Registration Form -->
            <form method="POST" action="{{ route('register') }}" class="form-fields">
                @csrf

                <!-- Name -->
                <div class="field-group">
                    <label for="name" class="field-label">
                        Full Name
                    </label>

                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        class="field-input"
                        placeholder="Enter your full name"
                        required
                        autofocus
                        autocomplete="name"
                    >

                    <x-input-error
                        :messages="$errors->get('name')"
                        class="mt-2"
                    />
                </div>

                <!-- Email -->
                <div class="field-group">
                    <label for="email" class="field-label">
                        Email Address
                    </label>

                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        class="field-input"
                        placeholder="name@example.com"
                        required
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
                        placeholder="Create a password"
                        required
                        autocomplete="new-password"
                    >

                    <x-input-error
                        :messages="$errors->get('password')"
                        class="mt-2"
                    />
                </div>

                <!-- Confirm Password -->
                <div class="field-group">
                    <label for="password_confirmation" class="field-label">
                        Confirm Password
                    </label>

                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        class="field-input"
                        placeholder="Confirm your password"
                        required
                        autocomplete="new-password"
                    >

                    <x-input-error
                        :messages="$errors->get('password_confirmation')"
                        class="mt-2"
                    />
                </div>

                <!-- Register Button -->
                <button type="submit" class="register-button">
                    CREATE YOUR ACCOUNT &nbsp; →
                </button>

            </form>

            <!-- Login Link -->
            <div class="divider"></div>

            <div class="text-center">
                <span class="text-xs text-gray-500">
                    Already have an account?
                </span>

                <a href="{{ route('login') }}" class="login-link ml-1">
                    Sign in
                </a>
            </div>

            <!-- Footer -->
            <footer class="footer mt-6">
                © {{ date('Y') }} <strong>SKUL.</strong>
                Attendance Management System.
                <br>
                All rights reserved.
            </footer>

        </section>

    </main>

</body>
</html>
