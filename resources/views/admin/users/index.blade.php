 <x-app-layout>

    <div class="user-management">

        {{-- Animated background decorations --}}
        <div class="ambient ambient-one"></div>
        <div class="ambient ambient-two"></div>

        {{-- HERO SECTION --}}
        <section class="users-hero">
            <div class="hero-glow"></div>

            <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-10 relative z-10">
                <div class="hero-content">

                    <div class="hero-label">
                        <span class="status-dot"></span>
                        ADMINISTRATOR WORKSPACE
                    </div>

                    <p class="hero-greeting">System administration / Users</p>

                    <h1>User Management<span>.</span></h1>

                    <p class="hero-description">
                        Manage system accounts, organize staff access
                        and maintain secure user permissions.
                    </p>

                    <div class="hero-actions">
                        <a href="{{ route('admin.users.create') }}" class="primary-action">
                            <span>+</span>
                            Create New User
                        </a>

                        <a href="{{ route('admin.dashboard') }}" class="secondary-action">
                            ← Back to Dashboard
                        </a>
                    </div>

                </div>

                <div class="hero-decoration">
                    <div class="decoration-ring ring-one"></div>
                    <div class="decoration-ring ring-two"></div>

                    <div class="hero-symbol">
                        <svg viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.5">
                            <circle cx="9" cy="8" r="4"/>
                            <path d="M2 21v-2a7 7 0 0114 0v2"/>
                            <path d="M19 8v6M16 11h6"/>
                        </svg>
                    </div>

                    <div class="floating-tag tag-one">✦ Access Control</div>
                    <div class="floating-tag tag-two">● System Active</div>
                </div>
            </div>

            <div class="hero-bottom-line"></div>
        </section>


        {{-- MAIN CONTENT --}}
        <main class="users-content">
            <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-10">

                {{-- PAGE HEADING --}}
                <div class="section-heading">
                    <div>
                        <span class="section-eyebrow">ACCOUNT ADMINISTRATION</span>

                        <h2>System <span>Users</span></h2>

                        <p>
                            View and manage administrator and teacher accounts.
                        </p>
                    </div>

                    <div class="total-badge">
                        <span class="total-dot"></span>
                        {{ $users->total() }} Registered Users
                    </div>
                </div>


                {{-- SUCCESS MESSAGE --}}
                @if(session('success'))
                    <div class="alert-success">
                        <span>✓</span>
                        {{ session('success') }}
                    </div>
                @endif


                {{-- ERROR MESSAGE --}}
                @if(session('error'))
                    <div class="alert-error">
                        <strong>Action could not be completed</strong>
                        <p>{{ session('error') }}</p>
                    </div>
                @endif


                {{-- VALIDATION ERRORS --}}
                @if($errors->any())
                    <div class="alert-error">
                        <strong>Please review the following:</strong>

                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif


                {{-- USER STATISTICS --}}
                <div class="statistics-grid">

                    <div class="stat-card">
                        <div class="stat-icon icon-burgundy">
                            <svg viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="1.7">
                                <path d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2"/>
                                <circle cx="9" cy="7" r="4"/>
                                <path d="M22 21v-2a4 4 0 00-3-3.87"/>
                            </svg>
                        </div>

                        <div>
                            <p>Total Accounts</p>
                            <h3>{{ \App\Models\User::count() }}</h3>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon icon-orange">
                            <svg viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="1.7">
                                <path d="M12 3l8 4v5c0 5-3.5 8-8 9-4.5-1-8-4-8-9V7l8-4z"/>
                                <path d="M9 12l2 2 4-4"/>
                            </svg>
                        </div>

                        <div>
                            <p>Administrators</p>
                            <h3>
                                {{ \App\Models\User::where('role', 'administrator')->count() }}
                            </h3>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon icon-dark">
                            <svg viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="1.7">
                                <path d="M12 3L2 8l10 5 10-5-10-5z"/>
                                <path d="M5 10v6c4 3 10 3 14 0v-6"/>
                            </svg>
                        </div>

                        <div>
                            <p>Teachers</p>
                            <h3>
                                {{ \App\Models\User::where('role', 'teacher')->count() }}
                            </h3>
                        </div>
                    </div>

                </div>


                {{-- USERS TABLE --}}
                <section class="users-panel">

                    <div class="panel-heading">
                        <div>
                            <span class="panel-eyebrow">DIRECTORY</span>

                            <h3>Registered Accounts</h3>

                            <p>A complete overview of system users.</p>
                        </div>

                        <a href="{{ route('admin.users.create') }}" class="add-user-button">
                            <span>+</span>
                            Add User
                        </a>
                    </div>


                    <div class="table-wrapper">
                        <table class="users-table">

                            <thead>
                                <tr>
                                    <th>User</th>
                                    <th>Email Address</th>
                                    <th>Assigned Role</th>
                                    <th>Account Status</th>
                                    <th>Date Registered</th>
                                    <th>Account ID</th>
                                    <th class="actions-heading">Actions</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse($users as $user)

                                    <tr>

                                        {{-- USER --}}
                                        <td>
                                            <div class="user-identity">
                                                <div class="user-avatar">
                                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                                </div>

                                                <div>
                                                    <strong>{{ $user->name }}</strong>
                                                    <span>System User</span>
                                                </div>
                                            </div>
                                        </td>


                                        {{-- EMAIL --}}
                                        <td>
                                            <span class="user-email">
                                                {{ $user->email }}
                                            </span>
                                        </td>


                                        {{-- ROLE --}}
                                        <td>
                                            @if($user->role === 'administrator')
                                                <span class="role-badge administrator">
                                                    <span></span>
                                                    Administrator
                                                </span>
                                            @else
                                                <span class="role-badge teacher">
                                                    <span></span>
                                                    Teacher
                                                </span>
                                            @endif
                                        </td>


                                        {{-- ACCOUNT STATUS --}}
                                        <td>
                                            @if($user->status === 'active')
                                                <span class="account-status active">
                                                    <span></span>
                                                    Active
                                                </span>
                                            @else
                                                <span class="account-status inactive">
                                                    <span></span>
                                                    Inactive
                                                </span>
                                            @endif
                                        </td>


                                        {{-- REGISTRATION DATE --}}
                                        <td>
                                            <span class="registered-date">
                                                {{ $user->created_at?->format('d M Y') ?? 'N/A' }}
                                            </span>
                                        </td>


                                        {{-- ACCOUNT ID --}}
                                        <td>
                                            <span class="account-id">
                                                #{{ $user->id }}
                                            </span>
                                        </td>


                                        {{-- ACTIONS --}}
                                        <td>
                                            <div class="action-buttons">

                                                {{-- EDIT --}}
                                                <a
                                                    href="{{ route('admin.users.edit', $user) }}"
                                                    class="edit-button"
                                                    title="Edit {{ $user->name }}"
                                                >
                                                    <svg viewBox="0 0 24 24"
                                                         fill="none"
                                                         stroke="currentColor"
                                                         stroke-width="1.8">
                                                        <path d="M12 20h9"/>
                                                        <path d="M16.5 3.5a2.12 2.12 0 013 3L8 18l-4 1 1-4Z"/>
                                                    </svg>
                                                    Edit
                                                </a>


                                                {{-- ACTIVATE / DEACTIVATE TEACHER --}}
                                                @if($user->role === 'teacher')
                                                    <form
                                                        action="{{ route('admin.users.toggle-status', $user) }}"
                                                        method="POST"
                                                        onsubmit="return confirm('Are you sure you want to {{ $user->status === 'active' ? 'deactivate' : 'activate' }} {{ addslashes($user->name) }}?');"
                                                    >
                                                        @csrf
                                                        @method('PATCH')

                                                        <button
                                                            type="submit"
                                                            class="{{ $user->status === 'active' ? 'deactivate-button' : 'activate-button' }}"
                                                            title="{{ $user->status === 'active' ? 'Deactivate' : 'Activate' }} {{ $user->name }}"
                                                        >
                                                            {{ $user->status === 'active' ? 'Deactivate' : 'Activate' }}
                                                        </button>
                                                    </form>
                                                @endif


                                                {{-- DELETE --}}
                                                <form
                                                    action="{{ route('admin.users.destroy', $user) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Are you sure you want to delete {{ addslashes($user->name) }}? This action cannot be undone.');"
                                                >
                                                    @csrf
                                                    @method('DELETE')

                                                    <button
                                                        type="submit"
                                                        class="delete-button"
                                                        title="Delete {{ $user->name }}"
                                                    >
                                                        <svg viewBox="0 0 24 24"
                                                             fill="none"
                                                             stroke="currentColor"
                                                             stroke-width="1.8">
                                                            <path d="M3 6h18"/>
                                                            <path d="M8 6V4h8v2"/>
                                                            <path d="M19 6l-1 14H6L5 6"/>
                                                            <path d="M10 11v5M14 11v5"/>
                                                        </svg>
                                                        Delete
                                                    </button>
                                                </form>

                                            </div>
                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="7">
                                            <div class="empty-state">

                                                <div class="empty-icon">
                                                    <svg viewBox="0 0 24 24" fill="none"
                                                         stroke="currentColor" stroke-width="1.5">
                                                        <circle cx="9" cy="8" r="4"/>
                                                        <path d="M2 21v-2a7 7 0 0114 0v2"/>
                                                        <path d="M19 8v6M16 11h6"/>
                                                    </svg>
                                                </div>

                                                <h4>No users registered yet.</h4>

                                                <p>
                                                    Create your first system account
                                                    to get started.
                                                </p>

                                                <a href="{{ route('admin.users.create') }}">
                                                    Create User →
                                                </a>

                                            </div>
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>
                        </table>
                    </div>


                    {{-- PAGINATION --}}
                    @if($users->hasPages())
                        <div class="pagination-wrapper">

                            <p>
                                Showing
                                <strong>{{ $users->firstItem() }}</strong>
                                to
                                <strong>{{ $users->lastItem() }}</strong>
                                of
                                <strong>{{ $users->total() }}</strong>
                                users
                            </p>

                            {{ $users->links() }}

                        </div>
                    @endif

                </section>


                {{-- INFORMATION SECTION --}}
                <section class="information-section">

                    <div class="information-icon">!</div>

                    <div>
                        <h3>Account Security</h3>

                        <p>
                            Only administrators can create and manage system
                            accounts. Teacher accounts can be deactivated temporarily
                            and reactivated when access is needed again. Deactivation
                            preserves the teacher record and assigned classes.
                            The system also protects the signed-in administrator
                            and the last remaining administrator account from deletion.
                        </p>
                    </div>

                </section>

            </div>
        </main>


        {{-- FOOTER --}}
        <footer class="users-footer">

            <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-10">

                <div class="footer-content">

                    <div>
                        <h2>SKUL<span>.</span></h2>

                        <p>
                            Simplifying student attendance management
                            through smarter digital administration.
                        </p>
                    </div>

                    <div class="footer-links">
                        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                        <a href="{{ route('admin.users.index') }}">User Management</a>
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


    {{-- PAGE STYLES --}}
    <style>

        .user-management {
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
            isolation: isolate;
        }

        .user-management [x-cloak] {
            display: none !important;
        }

        /* Ambient background */

        .ambient {
            position: absolute;
            z-index: -1;
            width: 350px;
            height: 350px;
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
            right: -200px;
            animation-delay: -5s;
        }

        @keyframes ambientMove {
            to {
                transform: translate(70px, 45px) scale(1.2);
            }
        }

        /* Hero */

        .users-hero {
            position: relative;
            overflow: hidden;
            min-height: 390px;
            display: flex;
            align-items: center;
            background:
                radial-gradient(ellipse at 80% 20%, rgba(178,62,83,.34), transparent 42%),
                linear-gradient(115deg, #211116 0%, #3b1926 55%, #65243c 100%);
            color: white;
        }

        .users-hero::before {
            content: "";
            position: absolute;
            inset: 0;
            opacity: .13;
            background-image: radial-gradient(#fff 1px, transparent 1px);
            background-size: 27px 27px;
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
            to {
                transform: scale(1.1);
                opacity: 1;
            }
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 680px;
            padding: 65px 0;
            animation: heroEnter .8s ease both;
        }

        @keyframes heroEnter {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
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
            margin-bottom: 25px;
        }

        .status-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--orange);
            box-shadow: 0 0 12px var(--orange);
            animation: dotPulse 1.8s infinite;
        }

        @keyframes dotPulse {
            50% { opacity: .35; }
        }

        .hero-greeting {
            color: #e6cbd2;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .hero-content h1 {
            font-size: clamp(34px, 5vw, 53px);
            font-weight: 850;
            letter-spacing: -2px;
            line-height: 1.15;
        }

        .hero-content h1 span {
            color: var(--orange);
        }

        .hero-description {
            margin-top: 17px;
            color: #d9c6cc;
            font-size: 14px;
            line-height: 1.8;
        }

        .hero-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 13px;
            margin-top: 28px;
        }

        .primary-action,
        .secondary-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 13px 19px;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 750;
            transition: all .3s ease;
        }

        .primary-action {
            background: var(--orange);
            color: #241219;
        }

        .primary-action:hover {
            background: #ffad72;
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(242,138,60,.25);
        }

        .primary-action span {
            font-size: 20px;
        }

        .secondary-action {
            color: white;
            border: 1px solid rgba(255,255,255,.25);
        }

        .secondary-action:hover {
            background: rgba(255,255,255,.1);
            border-color: var(--orange);
        }

        .hero-decoration {
            position: absolute;
            width: 280px;
            height: 280px;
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
            width: 210px;
            height: 210px;
            animation: rotateRing 25s linear infinite;
        }

        .ring-two {
            width: 270px;
            height: 270px;
            border-style: dashed;
            animation: rotateRing 35s linear infinite reverse;
        }

        @keyframes rotateRing {
            to { transform: rotate(360deg); }
        }

        .hero-symbol {
            width: 115px;
            height: 115px;
            padding: 27px;
            color: white;
            border: 1px solid rgba(255,255,255,.2);
            border-radius: 30px;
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
            50% { transform: translateY(-10px) rotate(3deg); }
        }

        .floating-tag {
            position: absolute;
            padding: 10px 14px;
            background: rgba(255,255,255,.1);
            border: 1px solid rgba(255,255,255,.2);
            backdrop-filter: blur(12px);
            border-radius: 9px;
            color: white;
            font-size: 10px;
            font-weight: 700;
            animation: symbolFloat 5s ease-in-out infinite;
        }

        .tag-one {
            top: 35px;
            right: -5px;
        }

        .tag-two {
            bottom: 35px;
            left: -15px;
            animation-delay: -2s;
        }

        .hero-bottom-line {
            position: absolute;
            bottom: 0;
            left: 0;
            height: 3px;
            width: 100%;
            background: linear-gradient(90deg, transparent, var(--orange), #a52d4b, transparent);
        }

        /* Main content */

        .users-content {
            position: relative;
            z-index: 1;
            padding-top: 55px;
            padding-bottom: 65px;
        }

        .section-heading {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 28px;
        }

        .section-eyebrow,
        .panel-eyebrow {
            color: #a43d58;
            font-size: 10px;
            font-weight: 850;
            letter-spacing: 2px;
        }

        .section-heading h2 {
            margin-top: 8px;
            font-size: 31px;
            font-weight: 850;
            letter-spacing: -1px;
            color: #2c2024;
        }

        .section-heading h2 span {
            color: #9b304c;
        }

        .section-heading p {
            margin-top: 7px;
            color: var(--muted);
            font-size: 13px;
        }

        .total-badge {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 11px 15px;
            border: 1px solid #eadfe1;
            border-radius: 30px;
            background: white;
            color: #6c424d;
            font-size: 11px;
            font-weight: 750;
            white-space: nowrap;
        }

        .total-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #e87932;
        }

        /* Alerts */

        .alert-success,
        .alert-error {
            padding: 15px 18px;
            margin-bottom: 20px;
            border-radius: 10px;
            font-size: 13px;
        }

        .alert-success {
            display: flex;
            align-items: center;
            gap: 12px;
            background: #e9f7ee;
            border: 1px solid #b8e2c6;
            color: #176b3b;
        }

        .alert-success span {
            font-size: 18px;
            font-weight: 800;
        }

        .alert-error {
            background: #fff0ef;
            border: 1px solid #f2c5c1;
            color: #a12e28;
        }

        .alert-error ul {
            margin: 7px 0 0 20px;
            list-style: disc;
        }

        .alert-error p {
            margin-top: 5px;
        }

        /* Statistics */

        .statistics-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 30px;
        }

        .stat-card {
            display: flex;
            align-items: center;
            gap: 17px;
            padding: 23px;
            border: 1px solid #eee3e5;
            border-radius: 14px;
            background: white;
            box-shadow: 0 8px 25px rgba(39,21,27,.035);
            transition: all .3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(39,21,27,.08);
        }

        .stat-icon {
            display: grid;
            place-items: center;
            width: 49px;
            height: 49px;
            flex-shrink: 0;
            border-radius: 13px;
            color: white;
        }

        .stat-icon svg {
            width: 24px;
            height: 24px;
        }

        .icon-burgundy {
            background: linear-gradient(135deg, #70243c, #a52d4b);
        }

        .icon-orange {
            background: linear-gradient(135deg, #e87932, #a84d27);
        }

        .icon-dark {
            background: linear-gradient(135deg, #393035, #1c171b);
        }

        .stat-card p {
            color: #82777b;
            font-size: 11px;
            font-weight: 650;
        }

        .stat-card h3 {
            margin-top: 4px;
            color: #2c2024;
            font-size: 27px;
            font-weight: 850;
        }

        /* User directory panel */

        .users-panel {
            overflow: hidden;
            border: 1px solid #eadfe1;
            border-radius: 17px;
            background: white;
            box-shadow: 0 12px 35px rgba(39,21,27,.045);
        }

        .panel-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 27px;
            border-bottom: 1px solid #f0e8e9;
            background:
                radial-gradient(circle at 100% 0%, rgba(165,45,75,.055), transparent 35%),
                #fff;
        }

        .panel-heading h3 {
            margin-top: 7px;
            font-size: 19px;
            font-weight: 850;
            color: #302127;
        }

        .panel-heading p {
            margin-top: 5px;
            font-size: 12px;
            color: #82777b;
        }

        .add-user-button {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 12px 17px;
            border-radius: 9px;
            background: #70243c;
            color: white;
            font-size: 11px;
            font-weight: 750;
            transition: all .3s ease;
        }

        .add-user-button:hover {
            background: #a52d4b;
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(112,36,60,.2);
        }

        .add-user-button span {
            font-size: 18px;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .users-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .users-table thead {
            background: #faf7f7;
        }

        .users-table th {
            padding: 16px 20px;
            color: #806b73;
            font-size: 9px;
            font-weight: 850;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .users-table td {
            padding: 18px 20px;
            border-top: 1px solid #f3eeee;
            color: #51464b;
            font-size: 12px;
            white-space: nowrap;
        }

        .users-table tbody tr {
            transition: background .25s ease;
        }

        .users-table tbody tr:hover {
            background: #fdf9fa;
        }

        .user-identity {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-avatar {
            display: grid;
            place-items: center;
            width: 39px;
            height: 39px;
            flex-shrink: 0;
            border-radius: 12px;
            background: #f4e8eb;
            color: #70243c;
            font-size: 15px;
            font-weight: 850;
        }

        .user-identity strong {
            display: block;
            color: #302127;
            font-size: 12px;
            font-weight: 800;
        }

        .user-identity div:last-child span {
            display: block;
            margin-top: 4px;
            color: #9a8d92;
            font-size: 10px;
        }

        .user-email,
        .registered-date {
            color: #75666d;
        }

        .role-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 11px;
            border-radius: 30px;
            font-size: 10px;
            font-weight: 750;
        }

        .role-badge span {
            width: 6px;
            height: 6px;
            border-radius: 50%;
        }

        .role-badge.administrator {
            background: #f5e9ed;
            color: #70243c;
        }

        .role-badge.administrator span {
            background: #a52d4b;
        }

        .role-badge.teacher {
            background: #fff0e6;
            color: #a84d27;
        }

        .role-badge.teacher span {
            background: #e87932;
        }

        .account-id {
            padding: 5px 9px;
            border-radius: 6px;
            background: #f6f2f3;
            color: #806b73;
            font-size: 10px;
            font-weight: 750;
        }

        /* Account status */

        .account-status {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 11px;
            border-radius: 30px;
            font-size: 10px;
            font-weight: 750;
        }

        .account-status > span {
            width: 6px;
            height: 6px;
            border-radius: 50%;
        }

        .account-status.active {
            background: #e9f7ee;
            color: #176b3b;
        }

        .account-status.active > span {
            background: #219653;
        }

        .account-status.inactive {
            background: #f2eeee;
            color: #766970;
        }

        .account-status.inactive > span {
            background: #9a8d92;
        }

        /* Actions */

        .actions-heading {
            text-align: right;
        }

        .action-buttons {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 8px;
        }

        .edit-button,
        .delete-button,
        .deactivate-button,
        .activate-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 9px 13px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 750;
            cursor: pointer;
            transition: all .25s ease;
        }

        .edit-button svg,
        .delete-button svg {
            width: 14px;
            height: 14px;
        }

        .edit-button {
            border: 1px solid #70243c;
            background: #fff;
            color: #70243c;
        }

        .edit-button:hover {
            background: #70243c;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 14px rgba(112,36,60,.18);
        }

        .delete-button {
            border: 1px solid #dc2626;
            background: white;
            color: #dc2626;
        }

        .delete-button:hover {
            background: #dc2626;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 14px rgba(220,38,38,.16);
        }

        .deactivate-button,
        .activate-button {
            border: 1px solid;
            background: white;
        }

        .deactivate-button {
            border-color: #d97706;
            color: #b45309;
        }

        .deactivate-button:hover {
            background: #d97706;
            color: white;
            transform: translateY(-2px);
        }

        .activate-button {
            border-color: #16a34a;
            color: #15803d;
        }

        .activate-button:hover {
            background: #16a34a;
            color: white;
            transform: translateY(-2px);
        }

        .edit-button:focus-visible,
        .delete-button:focus-visible,
        .deactivate-button:focus-visible,
        .activate-button:focus-visible {
            outline: 3px solid rgba(242,138,60,.5);
            outline-offset: 3px;
        }

        /* Empty state */

        .empty-state {
            display: flex;
            align-items: center;
            flex-direction: column;
            padding: 55px 20px;
            text-align: center;
        }

        .empty-icon {
            display: grid;
            place-items: center;
            width: 65px;
            height: 65px;
            border-radius: 18px;
            background: #f5e9ed;
            color: #70243c;
        }

        .empty-icon svg {
            width: 30px;
            height: 30px;
        }

        .empty-state h4 {
            margin-top: 17px;
            color: #302127;
            font-size: 15px;
            font-weight: 800;
        }

        .empty-state p {
            margin-top: 7px;
            color: #82777b;
            font-size: 12px;
        }

        .empty-state a {
            margin-top: 18px;
            color: #a43d58;
            font-size: 12px;
            font-weight: 800;
        }

        /* Pagination */

        .pagination-wrapper {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 18px;
            padding: 20px 25px;
            border-top: 1px solid #f0e8e9;
        }

        .pagination-wrapper > p {
            color: #82777b;
            font-size: 11px;
        }

        .pagination-wrapper strong {
            color: #70243c;
        }

        /* Information */

        .information-section {
            display: flex;
            align-items: flex-start;
            gap: 16px;
            margin-top: 28px;
            padding: 23px;
            border: 1px solid #eadfe1;
            border-radius: 13px;
            background:
                radial-gradient(circle at 100% 0%, rgba(165,45,75,.07), transparent 40%),
                white;
        }

        .information-icon {
            display: grid;
            place-items: center;
            width: 35px;
            height: 35px;
            flex-shrink: 0;
            border-radius: 10px;
            background: #70243c;
            color: white;
            font-size: 17px;
            font-weight: 800;
        }

        .information-section h3 {
            color: #302127;
            font-size: 13px;
            font-weight: 850;
        }

        .information-section p {
            max-width: 750px;
            margin-top: 6px;
            color: #82777b;
            font-size: 11px;
            line-height: 1.8;
        }

        /* Footer */

        .users-footer {
            position: relative;
            background: #211318;
            color: white;
            padding: 40px 0 20px;
        }

        .footer-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 30px;
            padding-bottom: 28px;
        }

        .footer-content h2 {
            font-size: 27px;
            font-weight: 900;
            letter-spacing: 2px;
        }

        .footer-content h2 span {
            color: var(--orange);
        }

        .footer-content p {
            max-width: 350px;
            margin-top: 8px;
            color: #bdaeb3;
            font-size: 11px;
            line-height: 1.8;
        }

        .footer-links {
            display: flex;
            flex-wrap: wrap;
            gap: 23px;
        }

        .footer-links a {
            color: #d3c4c9;
            font-size: 11px;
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
            flex-wrap: wrap;
            gap: 15px;
            padding-top: 18px;
            border-top: 1px solid rgba(255,255,255,.12);
            color: #a99aa0;
            font-size: 10px;
        }

        /* Responsive */

        @media (max-width: 1024px) {
            .hero-decoration {
                right: 1%;
                opacity: .6;
                transform: translateY(-50%) scale(.8);
            }

            .hero-content {
                max-width: 600px;
            }

            .statistics-grid {
                gap: 12px;
            }

            .stat-card {
                padding: 17px;
            }
        }

        @media (max-width: 700px) {
            .users-hero {
                min-height: 390px;
            }

            .hero-decoration {
                display: none;
            }

            .hero-content {
                padding: 55px 0;
            }

            .hero-content h1 {
                font-size: 36px;
            }

            .section-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .statistics-grid {
                grid-template-columns: 1fr;
            }

            .panel-heading {
                align-items: flex-start;
                flex-direction: column;
                padding: 21px;
            }

            .add-user-button {
                width: 100%;
                justify-content: center;
            }

            .pagination-wrapper {
                align-items: flex-start;
                flex-direction: column;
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
        }

        @media (max-width: 380px) {
            .hero-actions {
                align-items: stretch;
                flex-direction: column;
            }

            .hero-actions a {
                width: 100%;
            }

            .total-badge {
                font-size: 10px;
            }

            .action-buttons {
                flex-direction: column;
                align-items: stretch;
            }
        }

        /* Accessibility */

        @media (prefers-reduced-motion: reduce) {
            .user-management *,
            .user-management *::before,
            .user-management *::after {
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: .01ms !important;
            }
        }

    </style>

</x-app-layout>