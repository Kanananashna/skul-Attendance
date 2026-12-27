<x-app-layout>

    <div class="skul-dashboard">

        {{-- Animated Background Decorations --}}
        <div class="ambient ambient-one"></div>
        <div class="ambient ambient-two"></div>

        {{-- HERO / BACKGROUND BOXES --}}
        <section class="hero-section">
            <div class="hero-glow"></div>

            <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-10 relative z-10">

                <div class="hero-content">

                    <div class="hero-label">
                        <span class="status-dot"></span>
                        ADMINISTRATOR WORKSPACE
                    </div>

                    <div class="hero-heading">
                        <p class="hero-greeting">Welcome back,</p>

                        <h1>
                            {{ Auth::user()->name }}<span class="orange-dot">.</span>
                        </h1>
                    </div>

                    <div class="hero-description">
                        <p>One platform. Complete institutional oversight.</p>

                        <div class="flip-line">
                            <span class="flip-prefix">Your workspace to</span>

                            <span class="flip-words">
                                <span>Manage Students</span>
                                <span>Organize Classes</span>
                                <span>Track Attendance</span>
                                <span>Monitor Performance</span>
                            </span>
                        </div>
                    </div>

                    <div class="hero-actions">
                        <a href="#management" class="primary-action">
                            Explore Workspace
                            <span>→</span>
                        </a>

                        <a href="#quick-navigation" class="secondary-action">
                            Quick Navigation
                        </a>
                    </div>

                </div>

                {{-- Decorative Dashboard Graphic --}}
                <div class="hero-decoration">
                    <div class="decoration-ring ring-one"></div>
                    <div class="decoration-ring ring-two"></div>

                    <div class="hero-symbol">
                        <svg viewBox="0 0 100 100" fill="none">
                            <path d="M50 9L90 29V51C90 73 73 88 50 94C27 88 10 73 10 51V29L50 9Z"
                                  stroke="currentColor"
                                  stroke-width="3"/>

                            <path d="M32 50L44 62L69 37"
                                  stroke="#FB923C"
                                  stroke-width="6"
                                  stroke-linecap="round"
                                  stroke-linejoin="round"/>
                        </svg>
                    </div>

                    <div class="floating-tag tag-one">
                        <span>✦</span> Administration
                    </div>

                    <div class="floating-tag tag-two">
                        <span>●</span> System Active
                    </div>
                </div>

            </div>

            <div class="hero-bottom-line"></div>
        </section>


        {{-- DASHBOARD CONTENT --}}
        <main class="dashboard-content">

            <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-10">

                {{-- Section Heading --}}
                <div class="section-heading" id="management">

                    <div>
                        <span class="section-eyebrow">YOUR CONTROL CENTRE</span>

                        <h2>Management <span>Workspace</span></h2>

                        <p>
                            Everything you need to manage your institution,
                            organized in one place.
                        </p>
                    </div>

                    <div class="workspace-badge">
                        <span></span>
                        Administrator Access
                    </div>

                </div>


                {{-- 3D MANAGEMENT CARDS --}}
                <div class="management-grid">

                    {{-- Students --}}
                    <a href="#student-management"
                       id="student-management"
                       class="management-card card-burgundy"
                       style="--card-accent: #a52d4b;">

                        <div class="card-top">
                            <div class="card-icon">
                                <svg viewBox="0 0 24 24" fill="none"
                                     stroke="currentColor" stroke-width="1.7">
                                    <path d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2"/>
                                    <circle cx="9" cy="7" r="4"/>
                                    <path d="M22 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/>
                                </svg>
                            </div>

                            <span class="card-number">01</span>
                        </div>

                        <div class="card-body">
                            <span class="card-category">PEOPLE</span>

                            <h3>Student Management</h3>

                            <p>
                                Register, view, update and organize student
                                information.
                            </p>
                        </div>

                        <div class="card-bottom">
                            <span>Explore module</span>
                            <span class="card-arrow">↗</span>
                        </div>

                        <div class="card-glow"></div>
                    </a>


                    {{-- Teachers --}}
                    <a href="#teacher-management"
                       id="teacher-management"
                       class="management-card card-orange"
                       style="--card-accent: #e87932;">

                        <div class="card-top">
                            <div class="card-icon">
                                <svg viewBox="0 0 24 24" fill="none"
                                     stroke="currentColor" stroke-width="1.7">
                                    <path d="M12 3L2 8l10 5 10-5-10-5z"/>
                                    <path d="M5 10v6c4 3 10 3 14 0v-6"/>
                                    <path d="M22 8v7"/>
                                </svg>
                            </div>

                            <span class="card-number">02</span>
                        </div>

                        <div class="card-body">
                            <span class="card-category">STAFF</span>

                            <h3>Teacher Management</h3>

                            <p>
                                Create teacher accounts and manage teaching
                                staff information.
                            </p>
                        </div>

                        <div class="card-bottom">
                            <span>Explore module</span>
                            <span class="card-arrow">↗</span>
                        </div>

                        <div class="card-glow"></div>
                    </a>


                    {{-- Classes --}}
                    <a href="#class-management"
                       id="class-management"
                       class="management-card card-dark"
                       style="--card-accent: #5c4650;">

                        <div class="card-top">
                            <div class="card-icon">
                                <svg viewBox="0 0 24 24" fill="none"
                                     stroke="currentColor" stroke-width="1.7">
                                    <path d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4"/>
                                    <path d="M9 9v.01M9 12v.01M9 15v.01M9 18v.01"/>
                                </svg>
                            </div>

                            <span class="card-number">03</span>
                        </div>

                        <div class="card-body">
                            <span class="card-category">STRUCTURE</span>

                            <h3>Class Management</h3>

                            <p>
                                Create classes and organize student and teacher
                                assignments.
                            </p>
                        </div>

                        <div class="card-bottom">
                            <span>Explore module</span>
                            <span class="card-arrow">↗</span>
                        </div>

                        <div class="card-glow"></div>
                    </a>


                    {{-- Attendance --}}
                    <a href="#attendance-management"
                       id="attendance-management"
                       class="management-card card-orange"
                       style="--card-accent: #d97735;">

                        <div class="card-top">
                            <div class="card-icon">
                                <svg viewBox="0 0 24 24" fill="none"
                                     stroke="currentColor" stroke-width="1.7">
                                    <rect x="3" y="4" width="18" height="17" rx="2"/>
                                    <path d="M16 2v4M8 2v4M3 10h18"/>
                                    <path d="M8 15l2 2 5-5"/>
                                </svg>
                            </div>

                            <span class="card-number">04</span>
                        </div>

                        <div class="card-body">
                            <span class="card-category">DAILY OPERATIONS</span>

                            <h3>Attendance Management</h3>

                            <p>
                                Record, monitor and manage daily student
                                attendance.
                            </p>
                        </div>

                        <div class="card-bottom">
                            <span>Explore module</span>
                            <span class="card-arrow">↗</span>
                        </div>

                        <div class="card-glow"></div>
                    </a>


                    {{-- Reports --}}
                    <a href="#attendance-reports"
                       id="attendance-reports"
                       class="management-card card-dark"
                       style="--card-accent: #8c5365;">

                        <div class="card-top">
                            <div class="card-icon">
                                <svg viewBox="0 0 24 24" fill="none"
                                     stroke="currentColor" stroke-width="1.7">
                                    <path d="M3 3v18h18"/>
                                    <path d="M8 16v-5M13 16V5M18 16V9"/>
                                </svg>
                            </div>

                            <span class="card-number">05</span>
                        </div>

                        <div class="card-body">
                            <span class="card-category">ANALYTICS</span>

                            <h3>Attendance Reports</h3>

                            <p>
                                Review attendance summaries and monitor
                                institutional performance.
                            </p>
                        </div>

                        <div class="card-bottom">
                            <span>Explore module</span>
                            <span class="card-arrow">↗</span>
                        </div>

                        <div class="card-glow"></div>
                    </a>


                    {{-- Users --}}
                    <a href="#user-management"
                       id="user-management"
                       class="management-card card-burgundy"
                       style="--card-accent: #9b304c;">

                        <div class="card-top">
                            <div class="card-icon">
                                <svg viewBox="0 0 24 24" fill="none"
                                     stroke="currentColor" stroke-width="1.7">
                                    <path d="M12 3l8 4v5c0 5-3.5 8-8 9-4.5-1-8-4-8-9V7l8-4z"/>
                                    <path d="M9 12l2 2 4-4"/>
                                </svg>
                            </div>

                            <span class="card-number">06</span>
                        </div>

                        <div class="card-body">
                            <span class="card-category">ACCESS CONTROL</span>

                            <h3>User Management</h3>

                            <p>
                                Manage system accounts, user roles and
                                permissions.
                            </p>
                        </div>

                        <div class="card-bottom">
                            <span>Explore module</span>
                            <span class="card-arrow">↗</span>
                        </div>

                        <div class="card-glow"></div>
                    </a>

                </div>


                {{-- QUICK ACCESS BACKGROUND BOXES --}}
                <section class="quick-section" id="quick-navigation">

                    <div class="quick-heading">
                        <div>
                            <span class="section-eyebrow">QUICK ACCESS</span>
                            <h2>Navigate <span>faster.</span></h2>
                        </div>

                        <p>
                            Useful shortcuts for your daily administrative work.
                        </p>
                    </div>

                    <div class="quick-grid">

                        <a href="{{ route('profile.edit') }}" class="quick-box">
                            <div class="quick-icon">01</div>
                            <div>
                                <h4>My Profile</h4>
                                <p>Manage your personal information.</p>
                            </div>
                            <span>↗</span>
                        </a>

                        <a href="{{ route('admin.dashboard') }}" class="quick-box">
                            <div class="quick-icon">02</div>
                            <div>
                                <h4>Admin Dashboard</h4>
                                <p>Return to your main workspace.</p>
                            </div>
                            <span>↗</span>
                        </a>

                    </div>

                </section>

            </div>

        </main>


        {{-- FLOATING MAC-STYLE DOCK --}}
        <div class="floating-dock-wrapper" id="floating-dock">

            <div class="floating-dock">

                <a href="{{ route('admin.dashboard') }}"
                   class="dock-item"
                   aria-label="Dashboard">

                    <span class="dock-tooltip">Dashboard</span>

                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.8">
                        <path d="M3 10.5L12 3l9 7.5M5 9v11h14V9M9 20v-6h6v6"/>
                    </svg>
                </a>

                <a href="#student-management"
                   class="dock-item"
                   aria-label="Students">

                    <span class="dock-tooltip">Students</span>

                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.8">
                        <path d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M22 21v-2a4 4 0 00-3-3.87"/>
                    </svg>
                </a>

                <a href="#teacher-management"
                   class="dock-item"
                   aria-label="Teachers">

                    <span class="dock-tooltip">Teachers</span>

                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.8">
                        <path d="M12 3L2 8l10 5 10-5-10-5z"/>
                        <path d="M5 10v6c4 3 10 3 14 0v-6"/>
                    </svg>
                </a>

                <a href="#attendance-management"
                   class="dock-item"
                   aria-label="Attendance">

                    <span class="dock-tooltip">Attendance</span>

                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="4" width="18" height="17" rx="2"/>
                        <path d="M16 2v4M8 2v4M3 10h18"/>
                        <path d="M8 15l2 2 5-5"/>
                    </svg>
                </a>

                <a href="#attendance-reports"
                   class="dock-item"
                   aria-label="Reports">

                    <span class="dock-tooltip">Reports</span>

                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.8">
                        <path d="M3 3v18h18"/>
                        <path d="M8 16v-5M13 16V5M18 16V9"/>
                    </svg>
                </a>

                <span class="dock-divider"></span>

                <a href="{{ route('profile.edit') }}"
                   class="dock-item"
                   aria-label="Profile">

                    <span class="dock-tooltip">My Profile</span>

                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="8" r="4"/>
                        <path d="M4 21v-2a8 8 0 0116 0v2"/>
                    </svg>
                </a>

            </div>

        </div>


        {{-- FOOTER --}}
        <footer class="skul-footer">

            <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-10">

                <div class="footer-content">

                    <div class="footer-brand">
                        <h2>SKUL<span>.</span></h2>

                        <p>
                            Simplifying student attendance management
                            through smarter digital administration.
                        </p>
                    </div>

                    <div class="footer-links">
                        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                        <a href="#management">Management</a>
                        <a href="{{ route('profile.edit') }}">My Profile</a>
                    </div>

                </div>

                <div class="footer-bottom">
                    <p>
                        © {{ date('Y') }} SKUL Attendance Management System.
                        All rights reserved.
                    </p>

                    <p>Designed for smarter education management.</p>
                </div>

            </div>

        </footer>

    </div>


    {{-- DASHBOARD STYLES --}}
    <style>
        .skul-dashboard {
            --burgundy: #70243c;
            --burgundy-dark: #241219;
            --orange: #f28a3c;
            --ink: #211a1d;
            --muted: #82777b;
            --surface: #f8f5f3;

            position: relative;
            min-height: 100vh;
            overflow: hidden;
            background: var(--surface);
            color: var(--ink);
            padding-bottom: 100px;
            isolation: isolate;
        }

        [x-cloak] {
            display: none !important;
        }

        /* Ambient background effects */

        .ambient {
            position: absolute;
            z-index: -1;
            width: 360px;
            height: 360px;
            border-radius: 50%;
            filter: blur(100px);
            pointer-events: none;
            opacity: .12;
            animation: ambientMove 12s ease-in-out infinite alternate;
        }

        .ambient-one {
            background: #a52d4b;
            top: 550px;
            left: -200px;
        }

        .ambient-two {
            background: #f28a3c;
            top: 1100px;
            right: -220px;
            animation-delay: -5s;
        }

        @keyframes ambientMove {
            from { transform: translate(0, 0) scale(1); }
            to { transform: translate(70px, 45px) scale(1.2); }
        }

        /* Hero background box */

        .hero-section {
            position: relative;
            overflow: hidden;
            min-height: 440px;
            display: flex;
            align-items: center;
            background:
                radial-gradient(ellipse at 80% 20%, rgba(178,62,83,.34), transparent 42%),
                linear-gradient(115deg, #211116 0%, #3b1926 55%, #65243c 100%);
            color: white;
        }

        .hero-section::before {
            content: "";
            position: absolute;
            inset: 0;
            opacity: .13;
            background-image: radial-gradient(#ffffff 1px, transparent 1px);
            background-size: 27px 27px;
            mask-image: linear-gradient(to right, black, transparent);
        }

        .hero-glow {
            position: absolute;
            width: 420px;
            height: 420px;
            right: 10%;
            top: -220px;
            border-radius: 50%;
            border: 1px solid rgba(255,255,255,.13);
            box-shadow:
                0 0 0 40px rgba(255,255,255,.025),
                0 0 0 80px rgba(255,255,255,.02);
            animation: glowPulse 5s ease-in-out infinite alternate;
        }

        @keyframes glowPulse {
            from { transform: scale(.9); opacity: .5; }
            to { transform: scale(1.1); opacity: 1; }
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 680px;
            padding: 76px 0;
            animation: heroEnter .9s ease both;
        }

        @keyframes heroEnter {
            from {
                opacity: 0;
                transform: translateY(25px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .hero-label {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 9px 14px;
            border: 1px solid rgba(255,255,255,.18);
            border-radius: 30px;
            background: rgba(255,255,255,.07);
            color: #f5c6b0;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 2px;
            margin-bottom: 30px;
        }

        .status-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #f28a3c;
            box-shadow: 0 0 12px #f28a3c;
            animation: dotPulse 1.8s infinite;
        }

        @keyframes dotPulse {
            50% { opacity: .35; }
        }

        .hero-greeting {
            color: #e6cbd2;
            font-size: 19px;
            margin-bottom: 4px;
        }

        .hero-heading h1 {
            font-size: clamp(35px, 5vw, 57px);
            font-weight: 850;
            letter-spacing: -2px;
            line-height: 1.12;
            overflow-wrap: anywhere;
        }

        .orange-dot {
            color: var(--orange);
        }

        .hero-description {
            margin-top: 23px;
            color: #d9c6cc;
            font-size: 15px;
            line-height: 1.8;
        }

        /* Layout text flip */

        .flip-line {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 7px;
            margin-top: 5px;
            color: #fff;
            font-weight: 700;
        }

        .flip-words {
            position: relative;
            display: inline-block;
            width: 205px;
            height: 27px;
            color: #ffad72;
            overflow: hidden;
            vertical-align: bottom;
        }

        .flip-words span {
            position: absolute;
            left: 0;
            top: 0;
            opacity: 0;
            white-space: nowrap;
            animation: textFlip 12s infinite;
        }

        .flip-words span:nth-child(1) { animation-delay: 0s; }
        .flip-words span:nth-child(2) { animation-delay: 3s; }
        .flip-words span:nth-child(3) { animation-delay: 6s; }
        .flip-words span:nth-child(4) { animation-delay: 9s; }

        @keyframes textFlip {
            0% { opacity: 0; transform: translateY(100%); }
            5% { opacity: 1; transform: translateY(0); }
            20% { opacity: 1; transform: translateY(0); }
            25% { opacity: 0; transform: translateY(-100%); }
            100% { opacity: 0; transform: translateY(-100%); }
        }

        .hero-actions {
            display: flex;
            align-items: center;
            gap: 13px;
            flex-wrap: wrap;
            margin-top: 32px;
        }

        .primary-action,
        .secondary-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 14px;
            padding: 13px 20px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 750;
            transition: all .3s ease;
        }

        .primary-action {
            background: var(--orange);
            color: #241219;
            box-shadow: 0 8px 25px rgba(242,138,60,.2);
        }

        .primary-action:hover {
            background: #ffad72;
            transform: translateY(-4px);
            box-shadow: 0 13px 30px rgba(242,138,60,.3);
        }

        .primary-action span {
            font-size: 19px;
            transition: transform .3s;
        }

        .primary-action:hover span {
            transform: translateX(5px);
        }

        .secondary-action {
            color: #fff;
            border: 1px solid rgba(255,255,255,.25);
        }

        .secondary-action:hover {
            background: rgba(255,255,255,.1);
            border-color: var(--orange);
        }

        .hero-decoration {
            position: absolute;
            width: 300px;
            height: 300px;
            right: 7%;
            top: 50%;
            transform: translateY(-50%);
            display: grid;
            place-items: center;
        }

        .decoration-ring {
            position: absolute;
            border-radius: 50%;
            border: 1px solid rgba(255,255,255,.14);
        }

        .ring-one {
            width: 230px;
            height: 230px;
            animation: rotateRing 25s linear infinite;
        }

        .ring-two {
            width: 285px;
            height: 285px;
            border-style: dashed;
            animation: rotateRing 35s linear infinite reverse;
        }

        @keyframes rotateRing {
            to { transform: rotate(360deg); }
        }

        .hero-symbol {
            width: 125px;
            height: 125px;
            padding: 27px;
            color: white;
            border: 1px solid rgba(255,255,255,.2);
            border-radius: 32px;
            background: rgba(255,255,255,.07);
            backdrop-filter: blur(12px);
            box-shadow: 0 20px 70px rgba(0,0,0,.25);
            animation: symbolFloat 4s ease-in-out infinite;
        }

        .hero-symbol svg {
            width: 100%;
            height: 100%;
        }

        @keyframes symbolFloat {
            50% { transform: translateY(-12px) rotate(3deg); }
        }

        .floating-tag {
            position: absolute;
            padding: 11px 15px;
            background: rgba(255,255,255,.1);
            border: 1px solid rgba(255,255,255,.2);
            backdrop-filter: blur(12px);
            border-radius: 9px;
            color: white;
            font-size: 11px;
            font-weight: 700;
            box-shadow: 0 10px 25px rgba(0,0,0,.12);
            animation: symbolFloat 5s ease-in-out infinite;
        }

        .floating-tag span {
            color: var(--orange);
            margin-right: 5px;
        }

        .tag-one { top: 45px; right: -5px; }
        .tag-two { bottom: 40px; left: -15px; animation-delay: -2s; }

        .hero-bottom-line {
            position: absolute;
            bottom: 0;
            left: 0;
            height: 3px;
            width: 100%;
            background: linear-gradient(90deg, transparent, var(--orange), #a52d4b, transparent);
        }

        /* Main dashboard */

        .dashboard-content {
            position: relative;
            z-index: 1;
            padding-top: 65px;
            padding-bottom: 55px;
        }

        .section-heading,
        .quick-heading {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 30px;
        }

        .section-eyebrow {
            color: #a43d58;
            font-size: 10px;
            font-weight: 850;
            letter-spacing: 2.2px;
        }

        .section-heading h2,
        .quick-heading h2 {
            margin-top: 8px;
            font-size: clamp(25px, 3vw, 33px);
            font-weight: 850;
            letter-spacing: -1px;
            color: #2c2024;
        }

        .section-heading h2 span,
        .quick-heading h2 span {
            color: #9b304c;
        }

        .section-heading p,
        .quick-heading p {
            margin-top: 7px;
            color: var(--muted);
            font-size: 13px;
        }

        .workspace-badge {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 14px;
            border: 1px solid #eadfe1;
            border-radius: 30px;
            color: #6c424d;
            background: #fff;
            font-size: 11px;
            font-weight: 750;
            white-space: nowrap;
        }

        .workspace-badge span {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #e87932;
        }

        /* 3D cards */

        .management-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 23px;
            perspective: 1200px;
        }

        .management-card {
            --card-accent: #a52d4b;

            position: relative;
            min-height: 265px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 25px;
            border-radius: 16px;
            border: 1px solid rgba(255,255,255,.09);
            color: white;
            text-decoration: none;
            isolation: isolate;
            transform-style: preserve-3d;
            transition:
                transform .45s cubic-bezier(.2,.8,.2,1),
                box-shadow .45s ease,
                border-color .35s ease;
            box-shadow: 0 10px 25px rgba(39,21,27,.09);
            animation: cardEnter .7s ease both;
        }

        .management-card:nth-child(2) { animation-delay: .08s; }
        .management-card:nth-child(3) { animation-delay: .16s; }
        .management-card:nth-child(4) { animation-delay: .24s; }
        .management-card:nth-child(5) { animation-delay: .32s; }
        .management-card:nth-child(6) { animation-delay: .4s; }

        @keyframes cardEnter {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .card-burgundy {
            background: linear-gradient(140deg, #70243c, #391824);
        }

        .card-orange {
            background: linear-gradient(140deg, #a84d27, #48251f);
        }

        .card-dark {
            background: linear-gradient(140deg, #393035, #1c171b);
        }

        .management-card:hover {
            transform: perspective(1000px) rotateX(3deg) rotateY(-3deg) translateY(-10px);
            box-shadow:
                0 25px 45px rgba(43,20,29,.2),
                0 0 0 1px var(--card-accent);
            border-color: var(--card-accent);
        }

        .management-card:focus-visible {
            outline: 3px solid var(--orange);
            outline-offset: 4px;
        }

        .card-top {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .card-icon {
            display: grid;
            place-items: center;
            width: 52px;
            height: 52px;
            border-radius: 14px;
            background: rgba(255,255,255,.12);
            border: 1px solid rgba(255,255,255,.13);
            color: #ffb078;
            transition: all .4s ease;
            transform: translateZ(20px);
        }

        .card-icon svg {
            width: 26px;
            height: 26px;
        }

        .management-card:hover .card-icon {
            background: var(--card-accent);
            color: white;
            transform: translateZ(35px) rotate(-8deg) scale(1.1);
        }

        .card-number {
            color: rgba(255,255,255,.36);
            font-size: 30px;
            font-weight: 850;
            transform: translateZ(15px);
        }

        .card-body {
            position: relative;
            z-index: 2;
            margin-top: 28px;
            transform: translateZ(15px);
        }

        .card-category {
            color: #ffb078;
            font-size: 9px;
            font-weight: 850;
            letter-spacing: 2px;
        }

        .card-body h3 {
            margin-top: 8px;
            font-size: 19px;
            font-weight: 800;
            letter-spacing: -.4px;
        }

        .card-body p {
            max-width: 280px;
            margin-top: 8px;
            color: rgba(255,255,255,.7);
            font-size: 12px;
            line-height: 1.7;
        }

        .card-bottom {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 25px;
            padding-top: 15px;
            border-top: 1px solid rgba(255,255,255,.13);
            color: rgba(255,255,255,.76);
            font-size: 11px;
            font-weight: 700;
            transform: translateZ(20px);
        }

        .card-arrow {
            display: grid;
            place-items: center;
            width: 29px;
            height: 29px;
            border-radius: 50%;
            color: #fff;
            background: rgba(255,255,255,.12);
            transition: all .3s ease;
        }

        .management-card:hover .card-arrow {
            background: var(--orange);
            color: #241219;
            transform: translate(3px,-3px);
        }

        .card-glow {
            position: absolute;
            z-index: 1;
            width: 180px;
            height: 180px;
            right: -100px;
            top: -100px;
            border-radius: 50%;
            background: var(--card-accent);
            opacity: .1;
            filter: blur(35px);
            transition: all .5s ease;
            pointer-events: none;
        }

        .management-card:hover .card-glow {
            opacity: .42;
            transform: scale(1.8);
        }

        /* Background quick-access boxes */

        .quick-section {
            position: relative;
            margin-top: 85px;
            padding: 38px;
            overflow: hidden;
            border: 1px solid #eadfe1;
            border-radius: 20px;
            background:
                radial-gradient(circle at 100% 0%, rgba(165,45,75,.08), transparent 35%),
                linear-gradient(135deg, #fff, #f3eceb);
            box-shadow: 0 15px 40px rgba(48,26,33,.04);
        }

        .quick-section::before {
            content: "";
            position: absolute;
            inset: 0;
            pointer-events: none;
            background-image: radial-gradient(#9b304c 1px, transparent 1px);
            background-size: 22px 22px;
            opacity: .07;
        }

        .quick-heading,
        .quick-grid {
            position: relative;
            z-index: 1;
        }

        .quick-heading {
            align-items: end;
        }

        .quick-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 15px;
        }

        .quick-box {
            position: relative;
            display: flex;
            align-items: center;
            gap: 17px;
            padding: 20px;
            border-radius: 13px;
            border: 1px solid #eee3e5;
            background: rgba(255,255,255,.86);
            transition: all .35s ease;
        }

        .quick-box:hover {
            background: #fff;
            border-color: #dca5b1;
            transform: translateX(6px);
            box-shadow: 0 12px 28px rgba(112,36,60,.1);
        }

        .quick-icon {
            display: grid;
            place-items: center;
            flex-shrink: 0;
            width: 43px;
            height: 43px;
            border-radius: 12px;
            background: #70243c;
            color: white;
            font-size: 12px;
            font-weight: 850;
        }

        .quick-box h4 {
            color: #322127;
            font-size: 14px;
            font-weight: 800;
        }

        .quick-box p {
            margin-top: 4px;
            color: #82777b;
            font-size: 11px;
        }

        .quick-box > span {
            margin-left: auto;
            color: #a33c58;
            font-size: 21px;
            transition: transform .3s;
        }

        .quick-box:hover > span {
            transform: translate(4px,-4px);
        }

        /* Floating dock */

        .floating-dock-wrapper {
            position: fixed;
            z-index: 100;
            left: 50%;
            bottom: 23px;
            transform: translateX(-50%);
            width: max-content;
            max-width: calc(100% - 25px);
        }

        .floating-dock {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 11px 14px;
            border: 1px solid rgba(255,255,255,.17);
            border-radius: 18px;
            background: rgba(35,19,26,.92);
            box-shadow:
                0 16px 45px rgba(24,10,15,.28),
                inset 0 1px rgba(255,255,255,.12);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
        }

        .dock-item {
            position: relative;
            display: grid;
            place-items: center;
            width: 43px;
            height: 43px;
            border-radius: 12px;
            color: #e9d9df;
            background: rgba(255,255,255,.055);
            transition: all .25s cubic-bezier(.2,.8,.2,1);
        }

        .dock-item svg {
            width: 21px;
            height: 21px;
        }

        .dock-item:hover {
            color: #fff;
            background: #a83d58;
            transform: translateY(-10px) scale(1.16);
            box-shadow: 0 8px 20px rgba(168,61,88,.35);
        }

        .dock-tooltip {
            position: absolute;
            bottom: calc(100% + 15px);
            left: 50%;
            transform: translate(-50%, 5px);
            padding: 7px 10px;
            border-radius: 6px;
            background: #241219;
            color: #fff;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
            opacity: 0;
            visibility: hidden;
            transition: all .2s ease;
            pointer-events: none;
        }

        .dock-tooltip::after {
            content: "";
            position: absolute;
            top: 100%;
            left: 50%;
            transform: translateX(-50%);
            border: 5px solid transparent;
            border-top-color: #241219;
        }

        .dock-item:hover .dock-tooltip,
        .dock-item:focus-visible .dock-tooltip {
            opacity: 1;
            visibility: visible;
            transform: translate(-50%,0);
        }

        .dock-divider {
            height: 27px;
            width: 1px;
            margin: 0 3px;
            background: rgba(255,255,255,.2);
        }

        /* Footer */

        .skul-footer {
            position: relative;
            background: #211318;
            color: white;
            padding: 42px 0 20px;
        }

        .footer-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 30px;
            padding-bottom: 30px;
        }

        .footer-brand h2 {
            font-size: 27px;
            font-weight: 900;
            letter-spacing: 2px;
        }

        .footer-brand h2 span {
            color: var(--orange);
        }

        .footer-brand p {
            max-width: 350px;
            margin-top: 8px;
            color: #bdaeb3;
            font-size: 12px;
            line-height: 1.8;
        }

        .footer-links {
            display: flex;
            gap: 25px;
            flex-wrap: wrap;
        }

        .footer-links a {
            color: #d3c4c9;
            font-size: 12px;
            font-weight: 650;
            transition: color .25s ease;
        }

        .footer-links a:hover {
            color: var(--orange);
        }

        .footer-bottom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding-top: 19px;
            border-top: 1px solid rgba(255,255,255,.12);
            color: #a99aa0;
            font-size: 10px;
        }

        /* Responsive design */

        @media (max-width: 1024px) {
            .management-grid {
                grid-template-columns: repeat(2, minmax(0,1fr));
            }

            .hero-decoration {
                right: 1%;
                opacity: .65;
                transform: translateY(-50%) scale(.8);
            }

            .hero-content {
                max-width: 620px;
            }
        }

        @media (max-width: 700px) {
            .hero-section {
                min-height: 440px;
            }

            .hero-content {
                padding: 65px 0;
            }

            .hero-decoration {
                display: none;
            }

            .hero-heading h1 {
                font-size: 38px;
            }

            .section-heading,
            .quick-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .management-grid {
                grid-template-columns: 1fr;
                gap: 16px;
            }

            .management-card {
                min-height: 245px;
            }

            .quick-section {
                padding: 24px 17px;
                margin-top: 55px;
            }

            .quick-grid {
                grid-template-columns: 1fr;
            }

            .footer-content {
                align-items: flex-start;
                flex-direction: column;
            }

            .footer-bottom {
                align-items: flex-start;
                flex-direction: column;
                line-height: 1.8;
            }

            .floating-dock {
                gap: 4px;
                padding: 8px;
            }

            .dock-item {
                width: 38px;
                height: 39px;
            }

            .dock-item svg {
                width: 19px;
                height: 19px;
            }

            .floating-dock-wrapper {
                bottom: 12px;
            }
        }

        @media (max-width: 380px) {
            .dock-item {
                width: 33px;
                height: 36px;
            }

            .floating-dock {
                gap: 2px;
            }

            .hero-actions {
                align-items: stretch;
                flex-direction: column;
            }

            .hero-actions a {
                width: 100%;
            }
        }

        /* Reduced motion accessibility */

        @media (prefers-reduced-motion: reduce) {
            .skul-dashboard *,
            .skul-dashboard *::before,
            .skul-dashboard *::after {
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: .01ms !important;
                scroll-behavior: auto !important;
            }
        }
    </style>

</x-app-layout>
