<x-app-layout>
    <style>
        :root {
            --skul-burgundy: #702d40;
            --skul-burgundy-dark: #351522;
            --skul-orange: #f28a3c;
            --skul-black: #090709;
            --skul-surface: #151014;
        }

        /* MAIN BACKGROUND */
        .skul-dashboard {
            position: relative;
            isolation: isolate;
            min-height: 100vh;
            overflow: hidden;
            color: #fff;
            background:
                radial-gradient(ellipse at 15% 15%, rgba(112,45,64,.25), transparent 45%),
                radial-gradient(ellipse at 85% 65%, rgba(242,138,60,.12), transparent 40%),
                #090709;
        }

        /* NOISE TEXTURE */
        .skul-dashboard::before {
            content: "";
            position: absolute;
            inset: 0;
            z-index: -1;
            pointer-events: none;
            opacity: .13;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 180 180' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.92' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='.42'/%3E%3C/svg%3E");
            animation: noiseMove .35s steps(3) infinite;
        }

        @keyframes noiseMove {
            0% { transform: translate(0,0); }
            25% { transform: translate(1%,-1%); }
            50% { transform: translate(-1%,1%); }
            75% { transform: translate(1%,1%); }
            100% { transform: translate(-1%,-1%); }
        }

        /* AURORA BACKGROUND */
        .aurora {
            position: absolute;
            inset: 0;
            z-index: -2;
            overflow: hidden;
            pointer-events: none;
        }

        .aurora span {
            position: absolute;
            width: 65vw;
            height: 55vw;
            min-width: 400px;
            min-height: 400px;
            border-radius: 50%;
            filter: blur(100px);
            opacity: .19;
            mix-blend-mode: screen;
            animation: auroraFloat 18s ease-in-out infinite alternate;
        }

        .aurora span:nth-child(1) {
            top: -25%;
            left: -20%;
            background: radial-gradient(circle, #702d40, transparent 70%);
        }

        .aurora span:nth-child(2) {
            top: 20%;
            right: -30%;
            background: radial-gradient(circle, #f28a3c, transparent 70%);
            animation-delay: -6s;
            animation-duration: 23s;
        }

        .aurora span:nth-child(3) {
            bottom: -35%;
            left: 20%;
            background: radial-gradient(circle, #4c172e, transparent 70%);
            animation-delay: -10s;
            animation-duration: 25s;
        }

        @keyframes auroraFloat {
            0% { transform: translate3d(-5%, 0, 0) rotate(0deg) scale(1); }
            50% { transform: translate3d(10%, 8%, 0) rotate(15deg) scale(1.2); }
            100% { transform: translate3d(-2%, 15%, 0) rotate(-10deg) scale(.9); }
        }

        /* GRADIENT TEXT HOVER */
        .gradient-hover {
            display: inline-block;
            transition: background .4s ease, color .4s ease;
        }

        .gradient-hover:hover {
            background: linear-gradient(
                100deg,
                #f28a3c,
                #ffbd83,
                #702d40,
                #f28a3c
            );
            background-size: 250% auto;
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            -webkit-text-stroke: .5px rgba(255,255,255,.65);
            animation: gradientText 2.5s linear infinite;
        }

        @keyframes gradientText {
            to { background-position: 250% center; }
        }

        /* WELCOME BANNER */
        .welcome-banner {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            border: 1px solid rgba(242,138,60,.25);
            border-radius: 28px;
            background: linear-gradient(
                120deg,
                rgba(112,45,64,.95),
                rgba(28,12,21,.97) 65%
            );
            box-shadow: 0 25px 70px rgba(0,0,0,.4);
        }

        .welcome-banner::before {
            content: "";
            position: absolute;
            z-index: -1;
            width: 420px;
            height: 420px;
            top: -250px;
            right: 5%;
            border-radius: 50%;
            background: rgba(242,138,60,.3);
            filter: blur(75px);
            animation: bannerGlow 7s ease-in-out infinite alternate;
        }

        @keyframes bannerGlow {
            from { transform: translate(0,0) scale(.8); }
            to { transform: translate(-70px,100px) scale(1.3); }
        }

        /* BUTTON EFFECTS */
        .skul-button {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            overflow: hidden;
            border: 1px solid rgba(255,255,255,.12);
            transition: transform .3s ease, box-shadow .3s ease,
                        background .3s ease;
        }

        .skul-button::before {
            content: "";
            position: absolute;
            top: 0;
            left: -120%;
            width: 80%;
            height: 100%;
            background: linear-gradient(
                110deg,
                transparent,
                rgba(255,255,255,.35),
                transparent
            );
            transform: skewX(-20deg);
            transition: left .6s ease;
        }

        .skul-button:hover::before {
            left: 140%;
        }

        .skul-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(242,138,60,.25);
        }

        /* SLIDING CARD HIGHLIGHT */
        .cards-grid {
            position: relative;
            isolation: isolate;
        }

        .card-glider {
            position: absolute;
            z-index: 0;
            top: 0;
            left: 0;
            width: 0;
            height: 0;
            pointer-events: none;
            border-radius: 22px;
            opacity: 0;
            background: linear-gradient(
                135deg,
                rgba(112,45,64,.55),
                rgba(242,138,60,.22)
            );
            border: 1px solid rgba(242,138,60,.75);
            box-shadow:
                0 0 25px rgba(242,138,60,.15),
                inset 0 0 25px rgba(242,138,60,.08);
            transition:
                transform .38s cubic-bezier(.2,.8,.2,1),
                width .38s cubic-bezier(.2,.8,.2,1),
                height .38s cubic-bezier(.2,.8,.2,1),
                opacity .25s ease;
        }

        .cards-grid.has-hover .card-glider {
            opacity: 1;
        }

        /* DASHBOARD CARDS */
        .dashboard-card {
            position: relative;
            z-index: 1;
            isolation: isolate;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-width: 0;
            min-height: 310px;
            padding: 30px 26px;
            overflow: hidden;
            border: 1px solid rgba(255,255,255,.09);
            border-radius: 22px;
            background: rgba(21,16,20,.88);
            box-shadow: 0 12px 35px rgba(0,0,0,.2);
            text-align: center;
            transition:
                transform .35s cubic-bezier(.2,.8,.2,1),
                border-color .35s ease,
                box-shadow .35s ease,
                background .35s ease;
        }

        .dashboard-card:hover {
            transform: translateY(-7px);
            border-color: rgba(242,138,60,.65);
            background: rgba(35,19,28,.95);
            box-shadow: 0 18px 45px rgba(0,0,0,.35);
        }

        /* CARD TOP SECTION */
        .card-top {
            display: flex;
            width: 100%;
            flex-direction: column;
            align-items: center;
            gap: 17px;
        }

        .dashboard-card .card-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition:
                transform .4s cubic-bezier(.2,.8,.2,1),
                background .3s ease,
                color .3s ease,
                box-shadow .3s ease;
        }

        .dashboard-card:hover .card-icon {
            transform: translateY(-4px) rotate(-5deg) scale(1.08);
            background: rgba(242,138,60,.18);
            color: #ffae70;
            box-shadow: 0 0 25px rgba(242,138,60,.15);
        }

        /* CARD CONTENT */
        .card-content {
            display: flex;
            width: 100%;
            flex: 1;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 20px 0 17px;
        }

        .card-content h3 {
            margin: 0;
            line-height: 1.4;
        }

        .card-content p {
            width: 100%;
            max-width: 290px;
            margin-top: 13px;
            line-height: 1.8;
        }

        /* CARD FOOTER */
        .card-divider {
            display: flex;
            width: 100%;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-top: auto;
            padding-top: 17px;
            border-top: 1px solid rgba(255,255,255,.09);
            text-align: left;
        }

        .dashboard-card .card-arrow {
            display: inline-block;
            flex-shrink: 0;
            transition: transform .3s ease, color .3s ease;
        }

        .dashboard-card:hover .card-arrow {
            transform: translateX(6px);
            color: #ffae70;
        }

        /* PROFILE CARD */
        .profile-card {
            background: linear-gradient(135deg, #702d40, #241018 85%);
            border-color: rgba(242,138,60,.35);
        }

        .profile-card:hover {
            background: linear-gradient(135deg, #87364e, #321421 85%);
        }

        /* ASSIGNED CLASS CARDS */
        .assigned-class-card {
            border: 1px solid rgba(255,255,255,.09);
            background: rgba(21,16,20,.9);
            box-shadow: 0 12px 35px rgba(0,0,0,.2);
            transition:
                transform .3s ease,
                border-color .3s ease,
                box-shadow .3s ease;
        }

        .assigned-class-card:hover {
            transform: translateY(-5px);
            border-color: rgba(242,138,60,.55);
            box-shadow: 0 18px 40px rgba(0,0,0,.3);
        }

        /* RESPONSIVE CARD SPACING */
        @media (max-width: 640px) {
            .dashboard-card {
                min-height: 290px;
                padding: 25px 22px;
            }

            .card-content {
                padding: 17px 0;
            }
        }

        /* REDUCED MOTION ACCESSIBILITY */
        @media (prefers-reduced-motion: reduce) {
            .skul-dashboard *,
            .skul-dashboard *::before,
            .skul-dashboard *::after {
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: .01ms !important;
            }
        }
    </style>

    <div class="skul-dashboard">

        <!-- BACKGROUND EFFECTS -->
        <div class="aurora" aria-hidden="true">
            <span></span>
            <span></span>
            <span></span>
        </div>

        <div class="relative z-10 mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">

            <!-- WELCOME SECTION -->
            <section class="welcome-banner mb-12 p-7 sm:p-10 lg:p-12">

                <div class="relative z-10 flex flex-col justify-between gap-9 md:flex-row md:items-center">

                    <div class="max-w-2xl">

                        <div class="mb-6 inline-flex items-center gap-3 rounded-full border border-orange-300/20 bg-black/20 px-4 py-2 text-xs font-bold uppercase tracking-[.22em] text-orange-200 backdrop-blur">
                            <span class="h-2 w-2 animate-pulse rounded-full bg-[#f28a3c] shadow-[0_0_12px_#f28a3c]"></span>
                            SKUL | TEACHER WORKSPACE
                        </div>

                        <h1 class="text-3xl font-black tracking-tight text-white sm:text-4xl lg:text-5xl">
                            Welcome back,
                            <span class="gradient-hover text-[#f28a3c]">
                                {{ Auth::user()->name }}!
                            </span>
                        </h1>

                        <p class="mt-5 max-w-xl text-sm leading-8 text-white/75 sm:text-base">
                            Your teaching workspace is ready. Manage your assigned
                            classes, support your students, and keep attendance
                            records up to date—all from one place.
                        </p>

                        <div class="mt-8 flex flex-wrap items-center gap-4">

                            <a href="{{ route('profile.edit') }}"
                               class="skul-button rounded-xl bg-[#f28a3c] px-6 py-3.5 text-sm font-extrabold text-[#160c10] shadow-lg shadow-orange-950/30">
                                <span>View My Profile</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>

                            <div class="rounded-xl border border-white/15 bg-black/20 px-5 py-3.5 text-sm font-semibold text-white/80 backdrop-blur">
                                <span class="mr-2 text-[#f28a3c]">●</span>
                                Signed in as Teacher
                            </div>

                        </div>
                    </div>

                    <!-- DECORATIVE TEACHER ICON -->
                    <div class="hidden shrink-0 md:block">
                        <div class="flex h-40 w-40 items-center justify-center rounded-full border border-orange-300/20 bg-black/20 shadow-[0_0_60px_rgba(242,138,60,.12)] backdrop-blur">
                            <svg class="h-24 w-24 text-[#f28a3c]"
                                 fill="none"
                                 stroke="currentColor"
                                 viewBox="0 0 24 24"
                                 stroke-width="1.1">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M12 3L2 8l10 5 10-5-10-5z"/>
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M6 10v5c3 3 9 3 12 0v-5"/>
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M22 8v7"/>
                            </svg>
                        </div>
                    </div>

                </div>
            </section>


            <!-- DASHBOARD INTRODUCTION -->
            <div class="mb-8 flex flex-col justify-between gap-3 sm:flex-row sm:items-end">

                <div>
                    <p class="text-xs font-bold uppercase tracking-[.25em] text-[#f28a3c]">
                        YOUR DASHBOARD
                    </p>

                    <h2 class="gradient-hover mt-2 text-2xl font-black text-white sm:text-3xl">
                        Teaching Overview
                    </h2>

                    <p class="mt-3 max-w-2xl text-sm leading-7 text-white/55">
                        Quickly access the tools you need to organise your classes,
                        manage student information, and monitor daily attendance.
                    </p>
                </div>

                <div class="text-xs font-semibold uppercase tracking-widest text-white/40">
                    Teacher Workspace
                </div>

            </div>


            <!-- DASHBOARD CARDS -->
            <div class="cards-grid grid grid-cols-1 gap-6 sm:grid-cols-2 xl:grid-cols-3">

                <div class="card-glider" aria-hidden="true"></div>

                <!-- MY CLASSES -->
                <article class="dashboard-card"
                         data-hover-card tabindex="0">

                    <div class="card-top">
                        <div class="card-icon h-16 w-16 rounded-2xl bg-[#702d40]/25 text-[#f28a3c]">
                            <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                                      d="M12 6.5V20m0-13.5C10.5 5.5 8 5 5 5v13c3 0 5.5.5 7 1.5m0-13C13.5 5.5 16 5 19 5v13c-3 0-5.5.5-7 1.5"/>
                            </svg>
                        </div>

                        <span class="rounded-full border border-green-400/20 bg-green-400/10 px-3 py-1.5 text-[10px] font-bold uppercase tracking-wider text-green-300">
                            Available
                        </span>
                    </div>

                    <div class="card-content">
                        <h3 class="gradient-hover text-xl font-bold text-white">
                            My Classes
                        </h3>

                        <p class="text-4xl font-black text-[#f28a3c]">
                            {{ $totalAssignedClasses }}
                        </p>

                        <p class="text-sm text-white/55">
                            Classes currently assigned to your teacher account.
                        </p>
                    </div>

                    <div class="card-divider">
                        <span class="text-xs font-medium text-white/40">
                            Assigned Classes
                        </span>
                        <span class="card-arrow text-xl text-[#f28a3c]">&rarr;</span>
                    </div>
                </article>


                <!-- MY STUDENTS -->
                <article class="dashboard-card"
                         data-hover-card tabindex="0">

                    <div class="card-top">
                        <div class="card-icon h-16 w-16 rounded-2xl bg-[#702d40]/25 text-[#f28a3c]">
                            <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                                      d="M17 20h5v-2a4 4 0 00-5-3.87M9 20H2v-2a4 4 0 017.75-1.37M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a3 3 0 11-6 0 3 3 0 016 0zM9 10a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>

                        <span class="rounded-full border border-orange-400/20 bg-orange-400/10 px-3 py-1.5 text-[10px] font-bold uppercase tracking-wider text-orange-300">
                            Coming Soon
                        </span>
                    </div>

                    <div class="card-content">
                        <h3 class="gradient-hover text-xl font-bold text-white">
                            My Students
                        </h3>

                        <p class="text-sm text-white/55">
                            View student records and information for your assigned classes.
                        </p>
                    </div>

                    <div class="card-divider">
                        <span class="text-xs font-medium text-white/40">Student Directory</span>
                        <span class="card-arrow text-xl text-[#f28a3c]">&rarr;</span>
                    </div>
                </article>


                <!-- RECORD ATTENDANCE -->
                <article class="dashboard-card"
                         data-hover-card tabindex="0">

                    <div class="card-top">
                        <div class="card-icon h-16 w-16 rounded-2xl bg-[#702d40]/25 text-[#f28a3c]">
                            <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                                      d="M9 11l3 3L22 4M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h11"/>
                            </svg>
                        </div>

                        <span class="rounded-full border border-orange-400/20 bg-orange-400/10 px-3 py-1.5 text-[10px] font-bold uppercase tracking-wider text-orange-300">
                            Coming Soon
                        </span>
                    </div>

                    <div class="card-content">
                        <h3 class="gradient-hover text-xl font-bold text-white">
                            Record Attendance
                        </h3>

                        <p class="text-sm text-white/55">
                            Mark students present, absent, or late during each class session.
                        </p>
                    </div>

                    <div class="card-divider">
                        <span class="text-xs font-medium text-white/40">Daily Attendance</span>
                        <span class="card-arrow text-xl text-[#f28a3c]">&rarr;</span>
                    </div>
                </article>


                <!-- ATTENDANCE HISTORY -->
                <article class="dashboard-card"
                         data-hover-card tabindex="0">

                    <div class="card-top">
                        <div class="card-icon h-16 w-16 rounded-2xl bg-[#702d40]/25 text-[#f28a3c]">
                            <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                                      d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>

                        <span class="rounded-full border border-orange-400/20 bg-orange-400/10 px-3 py-1.5 text-[10px] font-bold uppercase tracking-wider text-orange-300">
                            Coming Soon
                        </span>
                    </div>

                    <div class="card-content">
                        <h3 class="gradient-hover text-xl font-bold text-white">
                            Attendance History
                        </h3>

                        <p class="text-sm text-white/55">
                            Review previous attendance records and track attendance patterns.
                        </p>
                    </div>

                    <div class="card-divider">
                        <span class="text-xs font-medium text-white/40">Attendance Records</span>
                        <span class="card-arrow text-xl text-[#f28a3c]">&rarr;</span>
                    </div>
                </article>


                <!-- ATTENDANCE REPORTS -->
                <article class="dashboard-card"
                         data-hover-card tabindex="0">

                    <div class="card-top">
                        <div class="card-icon h-16 w-16 rounded-2xl bg-[#702d40]/25 text-[#f28a3c]">
                            <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                                      d="M4 19V5m0 14h17M8 16v-5m4 5V8m4 8V4m4 12v-7"/>
                            </svg>
                        </div>

                        <span class="rounded-full border border-orange-400/20 bg-orange-400/10 px-3 py-1.5 text-[10px] font-bold uppercase tracking-wider text-orange-300">
                            Coming Soon
                        </span>
                    </div>

                    <div class="card-content">
                        <h3 class="gradient-hover text-xl font-bold text-white">
                            Attendance Reports
                        </h3>

                        <p class="text-sm text-white/55">
                            Explore attendance summaries and reports for your classes.
                        </p>
                    </div>

                    <div class="card-divider">
                        <span class="text-xs font-medium text-white/40">Reports & Analytics</span>
                        <span class="card-arrow text-xl text-[#f28a3c]">&rarr;</span>
                    </div>
                </article>


                <!-- MY PROFILE -->
                <a href="{{ route('profile.edit') }}"
                   class="dashboard-card profile-card"
                   data-hover-card>

                    <div class="card-top">
                        <div class="card-icon h-16 w-16 rounded-2xl bg-black/25 text-[#f28a3c]">
                            <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                                      d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM5 21a7 7 0 0114 0"/>
                            </svg>
                        </div>

                        <span class="rounded-full border border-white/20 bg-black/20 px-3 py-1.5 text-[10px] font-bold uppercase tracking-wider text-orange-200">
                            Available
                        </span>
                    </div>

                    <div class="card-content">
                        <h3 class="gradient-hover text-xl font-bold text-white">
                            My Profile
                        </h3>

                        <p class="text-sm text-white/70">
                            Manage your personal details, account information, and password.
                        </p>
                    </div>

                    <div class="card-divider">
                        <span class="text-xs font-medium text-white/60">Account Settings</span>
                        <span class="card-arrow text-xl text-[#f28a3c]">&rarr;</span>
                    </div>
                </a>

            </div>


            <!-- ASSIGNED CLASSES -->
            <section class="mt-12">

                <div class="mb-7">
                    <p class="text-xs font-bold uppercase tracking-[.25em] text-[#f28a3c]">
                        YOUR TEACHING RESPONSIBILITIES
                    </p>

                    <h2 class="gradient-hover mt-2 text-2xl font-black text-white sm:text-3xl">
                        My Assigned Classes
                    </h2>

                    <p class="mt-3 text-sm leading-7 text-white/55">
                        View the classes allocated to your account and their student totals.
                    </p>
                </div>

                @if($classes->isEmpty())

                    <div class="rounded-2xl border border-white/10 bg-[#151014]/90 px-6 py-12 text-center">

                        <div class="text-4xl text-[#f28a3c]">
                            📚
                        </div>

                        <h3 class="mt-5 text-lg font-bold text-white">
                            No Classes Assigned Yet
                        </h3>

                        <p class="mt-2 text-sm text-white/50">
                            Contact your administrator to have classes assigned to your account.
                        </p>

                    </div>

                @else

                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 xl:grid-cols-3">

                        @foreach($classes as $class)

                            <article class="assigned-class-card rounded-2xl p-6">

                                <div class="flex items-start justify-between gap-4">

                                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#702d40]/30 text-[#f28a3c]">

                                        <svg class="h-6 w-6"
                                             fill="none"
                                             stroke="currentColor"
                                             viewBox="0 0 24 24">

                                            <path stroke-linecap="round"
                                                  stroke-linejoin="round"
                                                  stroke-width="1.7"
                                                  d="M12 6.5V20m0-13.5C10.5 5.5 8 5 5 5v13c3 0 5.5.5 7 1.5m0-13C13.5 5.5 16 5 19 5v13c-3 0-5.5.5-7 1.5"/>

                                        </svg>

                                    </div>

                                    <span class="rounded-full border border-green-400/20 bg-green-400/10 px-3 py-1.5 text-[10px] font-bold uppercase tracking-wider text-green-300">
                                        {{ ucfirst($class->status) }}
                                    </span>

                                </div>

                                <h3 class="mt-6 text-xl font-bold text-white">
                                    {{ $class->class_name }}
                                </h3>

                                <p class="mt-2 text-xs font-semibold uppercase tracking-wider text-[#f28a3c]">
                                    {{ $class->class_identifier }}
                                </p>

                                <div class="mt-6 flex items-center justify-between border-t border-white/10 pt-5">

                                    <span class="text-sm text-white/50">
                                        Assigned Students
                                    </span>

                                    <span class="text-2xl font-black text-white">
                                        {{ $class->students_count }}
                                    </span>

                                </div>

                            </article>

                        @endforeach

                    </div>

                @endif

            </section>


            <!-- FOOTER -->
            <footer class="mt-12 border-t border-white/10 py-7">

                <div class="flex flex-col items-center justify-between gap-3 text-center sm:flex-row sm:text-left">

                    <div>
                        <p class="text-lg font-black tracking-widest text-white">
                            SKUL<span class="text-[#f28a3c]">.</span>
                        </p>

                        <p class="mt-1 text-xs text-white/40">
                            Making classroom management simpler and more effective.
                        </p>
                    </div>

                    <p class="text-xs text-white/35">
                        &copy; {{ date('Y') }} SKUL. All rights reserved.
                    </p>

                </div>

            </footer>

        </div>
    </div>


    <!-- SLIDING CARD HOVER SCRIPT -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const grids = document.querySelectorAll('.cards-grid');

            grids.forEach(function (grid) {

                const glider = grid.querySelector('.card-glider');
                const cards = grid.querySelectorAll('[data-hover-card]');

                if (!glider || !cards.length) return;

                let activeCard = null;
                let animationFrame = null;

                function moveGlider(card) {

                    if (!card) return;

                    const gridRect = grid.getBoundingClientRect();
                    const cardRect = card.getBoundingClientRect();

                    const left = cardRect.left - gridRect.left + grid.scrollLeft;
                    const top = cardRect.top - gridRect.top + grid.scrollTop;

                    glider.style.width = cardRect.width + 'px';
                    glider.style.height = cardRect.height + 'px';

                    glider.style.transform =
                        `translate3d(${left}px, ${top}px, 0)`;

                    grid.classList.add('has-hover');

                    activeCard = card;
                }

                function scheduleMove(card) {

                    if (animationFrame) {
                        cancelAnimationFrame(animationFrame);
                    }

                    animationFrame = requestAnimationFrame(function () {
                        moveGlider(card);
                    });
                }

                cards.forEach(function (card) {

                    card.addEventListener('mouseenter', function () {
                        scheduleMove(card);
                    });

                    card.addEventListener('focus', function () {
                        scheduleMove(card);
                    });

                    card.addEventListener('mouseleave', function (event) {

                        if (event.relatedTarget &&
                            grid.contains(event.relatedTarget)) {
                            return;
                        }

                        grid.classList.remove('has-hover');
                        activeCard = null;

                    });

                    card.addEventListener('blur', function () {

                        if (!grid.matches(':hover')) {
                            grid.classList.remove('has-hover');
                            activeCard = null;
                        }

                    });

                });

                grid.addEventListener('mouseleave', function () {
                    grid.classList.remove('has-hover');
                    activeCard = null;
                });

                window.addEventListener('resize', function () {

                    if (activeCard) {
                        scheduleMove(activeCard);
                    }

                });

            });

        });
    </script>

</x-app-layout>
