<x-app-layout>
    <div class="min-h-screen bg-[#f8f5f3] px-4 py-12 sm:px-6">

        <div class="mx-auto max-w-xl">

            <!-- Page Heading -->
            <div class="mb-8 text-center">
                <p class="text-xs font-bold uppercase tracking-[0.25em] text-[#f28a3c]">
                    SKUL Administrator Workspace
                </p>

                <h1 class="mt-3 text-3xl font-bold tracking-tight text-[#3b2038]">
                    Edit User Account
                </h1>

                <p class="mx-auto mt-3 max-w-sm text-sm leading-6 text-gray-600">
                    Update account information and manage the user's system access.
                </p>
            </div>

            <!-- Edit Form Card -->
            <div class="signup-card mx-auto w-full rounded-2xl border border-[#514651] bg-black p-5 text-white shadow-2xl sm:p-8">

                <!-- Header -->
                <div class="mb-6 flex items-center gap-4">
                    <div class="flex h-14 w-14 items-center justify-center rounded-xl border border-[#8a536f] bg-[#702d40] text-2xl font-extrabold text-white shadow-lg">
                        S
                    </div>

                    <div>
                        <h2 class="text-xl font-bold text-white">
                            Account Information
                        </h2>

                        <p class="mt-1 text-sm text-gray-300">
                            Editing account #{{ $user->id }}
                        </p>
                    </div>
                </div>

                <!-- Validation Errors -->
                @if ($errors->any())
                    <div class="mb-6 rounded-xl border border-red-500/50 bg-red-950 p-4">
                        <p class="mb-2 text-sm font-semibold text-white">
                            Please review the following errors:
                        </p>

                        <ul class="list-inside list-disc space-y-1 text-sm text-red-200">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Edit Form -->
                <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <!-- Full Name -->
                    <div class="input-container">
                        <label for="name" class="form-label">
                            Full Name
                        </label>

                        <input
                            id="name"
                            name="name"
                            type="text"
                            value="{{ old('name', $user->name) }}"
                            placeholder="Enter full name"
                            required
                            autofocus
                            class="form-input"
                        >

                        @error('name')
                            <p class="text-xs text-red-300">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="input-container">
                        <label for="email" class="form-label">
                            Email Address
                        </label>

                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email', $user->email) }}"
                            placeholder="name@example.com"
                            required
                            class="form-input"
                        >

                        @error('email')
                            <p class="text-xs text-red-300">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Role -->
                    <div class="input-container">
                        <label for="role" class="form-label">
                            Account Role
                        </label>

                        <select
                            id="role"
                            name="role"
                            required
                            class="form-input"
                        >
                            <option value="teacher"
                                {{ old('role', $user->role) === 'teacher' ? 'selected' : '' }}>
                                Teacher
                            </option>

                            <option value="administrator"
                                {{ old('role', $user->role) === 'administrator' ? 'selected' : '' }}>
                                Administrator
                            </option>
                        </select>

                        @error('role')
                            <p class="text-xs text-red-300">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                        <div class="input-container">
                            <label for="password" class="form-label">
                                New Password
                            </label>

                            <input
                                id="password"
                                name="password"
                                type="password"
                                placeholder="Leave blank to keep current"
                                autocomplete="new-password"
                                class="form-input"
                            >

                            @error('password')
                                <p class="text-xs text-red-300">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="input-container">
                            <label for="password_confirmation" class="form-label">
                                Confirm New Password
                            </label>

                            <input
                                id="password_confirmation"
                                name="password_confirmation"
                                type="password"
                                placeholder="Repeat new password"
                                autocomplete="new-password"
                                class="form-input"
                            >
                        </div>

                    </div>

                    <!-- Security Notice -->
                    <div class="rounded-xl border border-[#702d40] bg-[#21151c] p-4">
                        <div class="flex items-start gap-3">

                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-[#702d40] text-white">
                                ✦
                            </div>

                            <div>
                                <p class="text-sm font-semibold text-white">
                                    Account Security
                                </p>

                                <p class="mt-1 text-xs leading-5 text-gray-300">
                                    Leave both password fields empty to retain the current password. Changing the role affects the user's system permissions.
                                </p>
                            </div>

                        </div>
                    </div>

                    <!-- Submit -->
                    <button
                        type="submit"
                        class="group relative block h-12 w-full overflow-hidden rounded-lg bg-gradient-to-br from-[#702d40] to-[#3b2038] font-semibold text-white shadow-lg transition duration-300 hover:-translate-y-0.5 hover:shadow-xl focus:outline-none focus:ring-2 focus:ring-[#f28a3c] focus:ring-offset-2 focus:ring-offset-black"
                    >
                        <span class="relative z-10">
                            Save Account Changes →
                        </span>

                        <span class="button-glow"></span>
                        <span class="button-glow-blur"></span>
                    </button>

                </form>

                <div class="my-7 h-px w-full bg-gradient-to-r from-transparent via-[#702d40] to-transparent"></div>

                <!-- Navigation -->
                <div class="flex flex-col items-center justify-between gap-4 text-sm sm:flex-row">

                    <a
                        href="{{ route('admin.users.index') }}"
                        class="font-medium text-white transition hover:text-[#f28a3c]"
                    >
                        ← Back to User Management
                    </a>

                    <a
                        href="{{ route('admin.dashboard') }}"
                        class="font-semibold text-white transition hover:text-[#f28a3c]"
                    >
                        Administrator Dashboard
                    </a>

                </div>

            </div>

            <!-- Footer -->
            <div class="mt-8 text-center">
                <div class="mx-auto mb-3 flex h-11 w-11 items-center justify-center rounded-xl bg-[#702d40] font-extrabold text-white shadow-md">
                    S
                </div>

                <p class="text-sm font-bold tracking-widest text-[#3b2038]">
                    SKUL.
                </p>

                <p class="mt-1 text-xs text-gray-600">
                    Simplifying student attendance management through smarter digital administration.
                </p>
            </div>

        </div>
    </div>

    <style>
        .signup-card {
            background-color: #000000;
            color: #ffffff;
            box-shadow:
                0 20px 50px rgba(0, 0, 0, 0.18),
                0 5px 15px rgba(59, 32, 56, 0.12);
        }

        .input-container {
            display: flex;
            width: 100%;
            flex-direction: column;
            gap: 8px;
        }

        .form-label {
            color: #ffffff;
            font-size: 13px;
            font-weight: 600;
        }

        .form-input {
            width: 100%;
            border: 1px solid #514651;
            border-radius: 7px;
            background: #242124;
            padding: 11px 13px;
            font-size: 13px;
            color: #ffffff;
            outline: none;
            transition: all 250ms ease;
        }

        .form-input::placeholder {
            color: #bdb5bd;
        }

        .form-input:focus {
            background: #302830;
            color: #ffffff;
            border-color: #f28a3c;
            box-shadow: 0 0 0 3px rgba(242, 138, 60, 0.15);
        }

        .form-input option {
            background: #242124;
            color: #ffffff;
        }

        .button-glow {
            position: absolute;
            left: 0;
            bottom: 0;
            height: 1px;
            width: 100%;
            background: linear-gradient(to right, transparent, #f28a3c, transparent);
            opacity: 0;
            transition: opacity 500ms ease;
        }

        .button-glow-blur {
            position: absolute;
            left: 20%;
            bottom: -2px;
            height: 4px;
            width: 60%;
            border-radius: 50%;
            background: #f28a3c;
            filter: blur(7px);
            opacity: 0;
            transition: opacity 500ms ease;
        }

        button:hover .button-glow,
        button:hover .button-glow-blur {
            opacity: 1;
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                transition-duration: 0.01ms !important;
                animation-duration: 0.01ms !important;
            }
        }
    </style>
</x-app-layout>
