<x-app-layout>

    <style>
        :root {
            --skul-burgundy: #702d40;
            --skul-burgundy-dark: #351522;
            --skul-orange: #f28a3c;
            --skul-black: #080609;
            --skul-surface: #151016;
        }

        .student-page {
            position: relative;
            isolation: isolate;
            min-height: 100vh;
            overflow: hidden;
            padding: 55px 16px;
            background:
                radial-gradient(ellipse at 15% 15%, rgba(112,45,64,.32), transparent 38%),
                radial-gradient(ellipse at 85% 75%, rgba(242,138,60,.10), transparent 35%),
                linear-gradient(135deg,#080609,#180d17 50%,#090609);
        }

        .student-page::before {
            content: "";
            position: fixed;
            inset: 0;
            z-index: -1;
            pointer-events: none;
            opacity: .13;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 180 180' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.85' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='.55'/%3E%3C/svg%3E");
        }

        .ambient-glow {
            position: absolute;
            width: 380px;
            height: 380px;
            border-radius: 50%;
            filter: blur(110px);
            pointer-events: none;
            z-index: -1;
            opacity: .22;
        }

        .glow-one {
            top: 5%;
            left: -180px;
            background: var(--skul-burgundy);
        }

        .glow-two {
            right: -180px;
            bottom: 5%;
            background: var(--skul-orange);
            opacity: .12;
        }

        /* METEOR EFFECT */
        .meteor-field {
            position: absolute;
            inset: 0;
            overflow: hidden;
            pointer-events: none;
            z-index: -1;
        }

        .meteor {
            position: absolute;
            width: 150px;
            height: 1px;
            opacity: 0;
            transform: rotate(-35deg);
            background: linear-gradient(90deg,transparent,rgba(242,138,60,.2),rgba(242,138,60,.9),transparent);
            box-shadow: 0 0 12px rgba(242,138,60,.5);
            animation: meteor-fall linear infinite;
        }

        .meteor::after {
            content: "";
            position: absolute;
            right: 15px;
            top: -2px;
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: #ffd1a6;
            box-shadow: 0 0 12px 3px rgba(242,138,60,.6);
        }

        .meteor:nth-child(1) { top: 8%; left: 12%; animation-duration: 7s; }
        .meteor:nth-child(2) { top: 22%; left: 70%; animation-duration: 9s; animation-delay: 2s; }
        .meteor:nth-child(3) { top: 48%; left: 35%; animation-duration: 8s; animation-delay: 4s; }
        .meteor:nth-child(4) { top: 65%; left: 85%; animation-duration: 10s; animation-delay: 1s; }
        .meteor:nth-child(5) { top: 82%; left: 18%; animation-duration: 8s; animation-delay: 5s; }
        .meteor:nth-child(6) { top: 35%; left: 92%; animation-duration: 11s; animation-delay: 3s; }

        @keyframes meteor-fall {
            0% { opacity: 0; transform: translate(0,0) rotate(-35deg); }
            8% { opacity: .85; }
            35% { opacity: .7; }
            55%,100% { opacity: 0; transform: translate(-300px,300px) rotate(-35deg); }
        }

        .page-eyebrow {
            color: var(--skul-orange);
            letter-spacing: .24em;
            font-size: 11px;
            font-weight: 800;
        }

        .page-title {
            color: #fff;
            letter-spacing: -.035em;
            text-shadow: 0 0 25px rgba(112,45,64,.35);
        }

        .page-description { color: #b8aeb5; }

        .glass-panel {
            border: 1px solid rgba(196,119,145,.2);
            border-radius: 20px;
            background: rgba(20,14,21,.91);
            box-shadow: 0 20px 60px rgba(0,0,0,.28);
            backdrop-filter: blur(14px);
        }

        /* STATISTICS */
        .stat-card {
            position: relative;
            overflow: hidden;
            padding: 23px;
            border: 1px solid rgba(255,255,255,.09);
            border-radius: 17px;
            background: linear-gradient(145deg,rgba(112,45,64,.22),rgba(15,11,17,.85));
            transition: .3s ease;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            border-color: rgba(242,138,60,.5);
            box-shadow: 0 12px 30px rgba(112,45,64,.2);
        }

        .stat-label {
            color: #b8aeb5;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .1em;
            text-transform: uppercase;
        }

        .stat-value {
            color: #fff;
            font-size: 32px;
            font-weight: 850;
            margin-top: 10px;
        }

        .stat-icon {
            display: flex;
            width: 42px;
            height: 42px;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: rgba(242,138,60,.13);
            color: var(--skul-orange);
            font-size: 20px;
        }

        /* BUTTONS */
        .orange-button {
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(255,255,255,.2);
            background: linear-gradient(115deg,#e8792e,#f28a3c,#ffad61);
            color: #21100a;
            box-shadow: 0 7px 22px rgba(242,138,60,.2);
            transition: .3s ease;
        }

        .orange-button::before {
            content: "";
            position: absolute;
            top: -50%;
            left: -80%;
            width: 45%;
            height: 200%;
            transform: rotate(25deg);
            background: linear-gradient(90deg,transparent,rgba(255,255,255,.55),transparent);
            transition: left .65s ease;
        }

        .orange-button:hover::before { left: 140%; }

        .orange-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(242,138,60,.35);
        }

        .search-input {
            width: 100%;
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 11px;
            background: #0d0a0f;
            color: #fff;
            padding: 13px 15px;
            font-size: 13px;
            transition: .25s ease;
        }

        .search-input::placeholder { color: #80747e; }

        .search-input:focus {
            outline: none;
            border-color: var(--skul-orange);
            box-shadow: 0 0 0 3px rgba(242,138,60,.12);
        }

        /* TABLE */
        .table-container { overflow-x: auto; }

        .student-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        .student-table thead {
            background: rgba(112,45,64,.23);
        }

        .student-table th {
            padding: 16px 18px;
            color: #f0dce5;
            font-size: 11px;
            font-weight: 800;
            text-align: left;
            text-transform: uppercase;
            letter-spacing: .09em;
            white-space: nowrap;
        }

        .student-table td {
            padding: 17px 18px;
            border-top: 1px solid rgba(255,255,255,.065);
            color: #d8cdd5;
            font-size: 13px;
            vertical-align: middle;
        }

        .student-table tbody tr {
            transition: background .25s ease;
        }

        .student-table tbody tr:hover {
            background: rgba(112,45,64,.13);
        }

        .student-name {
            color: #fff;
            font-weight: 700;
        }

        .admission-number {
            color: #f5a66d;
            font-family: monospace;
            font-size: 12px;
        }

        .status-active {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            border: 1px solid rgba(74,222,128,.2);
            border-radius: 30px;
            background: rgba(22,163,74,.12);
            color: #86efac;
            padding: 5px 11px;
            font-size: 11px;
            font-weight: 750;
        }

        .status-inactive {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            border: 1px solid rgba(248,113,113,.2);
            border-radius: 30px;
            background: rgba(220,38,38,.12);
            color: #fca5a5;
            padding: 5px 11px;
            font-size: 11px;
            font-weight: 750;
        }

        .action-link {
            color: #f5a66d;
            font-size: 12px;
            font-weight: 750;
            transition: .2s ease;
        }

        .action-link:hover {
            color: #fff;
            text-decoration: underline;
        }

        .delete-button {
            border: 0;
            background: none;
            color: #fca5a5;
            font-size: 12px;
            font-weight: 750;
            cursor: pointer;
        }

        .delete-button:hover { color: #fff; }

        .empty-state {
            padding: 65px 20px;
            text-align: center;
            color: #a99ca6;
        }

        .empty-icon {
            display: flex;
            width: 65px;
            height: 65px;
            margin: 0 auto 18px;
            align-items: center;
            justify-content: center;
            border-radius: 20px;
            background: rgba(112,45,64,.25);
            color: var(--skul-orange);
            font-size: 28px;
        }

        /* PAGINATION */
        .pagination-area nav {
            display: flex;
            justify-content: center;
        }

        .pagination-area nav span,
        .pagination-area nav a {
            border-color: rgba(255,255,255,.1) !important;
            background: #171019 !important;
            color: #e8dfe6 !important;
        }

        .pagination-area nav a:hover {
            background: var(--skul-burgundy) !important;
            color: #fff !important;
        }

        .pagination-area nav [aria-current="page"] span {
            background: var(--skul-burgundy) !important;
            color: #fff !important;
        }

        .page-footer {
            color: #847783;
            letter-spacing: .04em;
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: .01ms !important;
            }
        }
    </style>

    <div class="student-page">

        <div class="ambient-glow glow-one"></div>
        <div class="ambient-glow glow-two"></div>

        <!-- METEOR BACKGROUND -->
        <div class="meteor-field" aria-hidden="true">
            <span class="meteor"></span>
            <span class="meteor"></span>
            <span class="meteor"></span>
            <span class="meteor"></span>
            <span class="meteor"></span>
            <span class="meteor"></span>
        </div>

        <div class="relative z-10 mx-auto max-w-7xl">

            <!-- HEADER -->
            <div class="mb-9 flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">

                <div>
                    <p class="page-eyebrow uppercase">
                        SKUL | Student Management
                    </p>

                    <h1 class="page-title mt-3 text-3xl font-extrabold sm:text-4xl">
                        Student Directory
                    </h1>

                    <p class="page-description mt-3 text-sm">
                        Manage student records, review registration details and monitor student status.
                    </p>
                </div>

                <a href="{{ route('admin.students.create') }}"
                   class="orange-button inline-flex items-center justify-center rounded-xl px-6 py-3 text-sm font-extrabold">
                    <span class="relative z-10">+ Register New Student</span>
                </a>

            </div>

            <!-- FLASH MESSAGES -->
            @if (session('success'))
                <div class="mb-6 rounded-xl border border-green-500/30 bg-green-900/20 px-5 py-4 text-sm font-semibold text-green-300">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 rounded-xl border border-red-500/30 bg-red-900/20 px-5 py-4 text-sm font-semibold text-red-300">
                    {{ session('error') }}
                </div>
            @endif

            <!-- STATISTICS -->
            <div class="mb-8 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">

                <div class="stat-card">
                    <div class="flex items-center justify-between">
                        <p class="stat-label">Total Students</p>
                        <div class="stat-icon">♙</div>
                    </div>
                    <p class="stat-value">{{ number_format($totalStudents) }}</p>
                    <p class="mt-2 text-xs text-gray-500">All registered student records</p>
                </div>

                <div class="stat-card">
                    <div class="flex items-center justify-between">
                        <p class="stat-label">Active Students</p>
                        <div class="stat-icon">✓</div>
                    </div>
                    <p class="stat-value">{{ number_format($activeStudents) }}</p>
                    <p class="mt-2 text-xs text-gray-500">Currently active records</p>
                </div>

                <div class="stat-card">
                    <div class="flex items-center justify-between">
                        <p class="stat-label">Inactive Students</p>
                        <div class="stat-icon">◷</div>
                    </div>
                    <p class="stat-value">{{ number_format($inactiveStudents) }}</p>
                    <p class="mt-2 text-xs text-gray-500">Inactive student records</p>
                </div>

            </div>

            <!-- DIRECTORY PANEL -->
            <div class="glass-panel overflow-hidden">

                <!-- SEARCH HEADER -->
                <div class="flex flex-col gap-5 border-b border-white/10 p-6 sm:flex-row sm:items-center sm:justify-between">

                    <div>
                        <h2 class="text-lg font-bold text-white">
                            Registered Accounts
                        </h2>

                        <p class="mt-1 text-xs text-gray-400">
                            A complete overview of registered students.
                        </p>
                    </div>

                    <form action="{{ route('admin.students.index') }}"
                          method="GET"
                          class="flex w-full flex-col gap-3 sm:w-auto sm:flex-row">

                        <input type="search"
                               name="search"
                               value="{{ $search }}"
                               placeholder="Search name or admission no..."
                               class="search-input sm:w-72">

                        <button type="submit"
                                class="rounded-xl border border-[#f28a3c]/40 bg-[#702d40]/50 px-5 py-3 text-sm font-bold text-white transition hover:bg-[#702d40]">
                            Search
                        </button>

                        @if ($search)
                            <a href="{{ route('admin.students.index') }}"
                               class="inline-flex items-center justify-center rounded-xl border border-white/10 px-4 py-3 text-xs font-semibold text-gray-300 transition hover:bg-white/10">
                                Clear
                            </a>
                        @endif

                    </form>

                </div>

                <!-- TABLE -->
                <div class="table-container">

                    @if ($students->count() > 0)

                        <table class="student-table">

                            <thead>
                                <tr>
                                    <th>Student</th>
                                    <th>Admission Number</th>
                                    <th>Gender</th>
                                    <th>Guardian</th>
                                    <th>Status</th>
                                    <th>Registered</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach ($students as $student)

                                    <tr>

                                        <td>
                                            <div class="student-name">
                                                {{ $student->full_name }}
                                            </div>
                                            <div class="mt-1 text-xs text-gray-500">
                                                ID: {{ $student->id }}
                                            </div>
                                        </td>

                                        <td>
                                            <span class="admission-number">
                                                {{ $student->admission_number }}
                                            </span>
                                        </td>

                                        <td>
                                            {{ $student->gender ?: '—' }}
                                        </td>

                                        <td>
                                            <div class="text-gray-200">
                                                {{ $student->guardian_name ?: 'Not provided' }}
                                            </div>
                                            @if ($student->guardian_phone)
                                                <div class="mt-1 text-xs text-gray-500">
                                                    {{ $student->guardian_phone }}
                                                </div>
                                            @endif
                                        </td>

                                        <td>
                                            @if ($student->status === 'active')
                                                <span class="status-active">
                                                    <span>●</span> Active
                                                </span>
                                            @else
                                                <span class="status-inactive">
                                                    <span>●</span> Inactive
                                                </span>
                                            @endif
                                        </td>

                                        <td class="whitespace-nowrap">
                                            {{ $student->created_at->format('d M Y') }}
                                        </td>

                                        <td>
                                            <div class="flex items-center gap-3">

                                                <a href="{{ route('admin.students.edit', $student) }}"
                                                   class="action-link">
                                                    Edit
                                                </a>

                                                <form action="{{ route('admin.students.destroy', $student) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Are you sure you want to delete this student record? This action cannot be undone.');">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit" class="delete-button">
                                                        Delete
                                                    </button>

                                                </form>

                                            </div>
                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    @else

                        <div class="empty-state">

                            <div class="empty-icon">
                                ♙
                            </div>

                            <h3 class="text-lg font-bold text-white">
                                {{ $search ? 'No Matching Students Found' : 'No Students Registered Yet' }}
                            </h3>

                            <p class="mx-auto mt-2 max-w-md text-sm leading-6">
                                {{ $search
                                    ? 'Try another name or admission number to find the student.'
                                    : 'Your student directory is currently empty. Register your first student to get started.'
                                }}
                            </p>

                            @if ($search)
                                <a href="{{ route('admin.students.index') }}"
                                   class="mt-5 inline-flex rounded-xl border border-white/15 px-5 py-3 text-sm font-semibold text-gray-200 transition hover:bg-white/10">
                                    Clear Search
                                </a>
                            @else
                                <a href="{{ route('admin.students.create') }}"
                                   class="orange-button mt-5 inline-flex rounded-xl px-6 py-3 text-sm font-extrabold">
                                    <span class="relative z-10">Register First Student</span>
                                </a>
                            @endif

                        </div>

                    @endif

                </div>

                <!-- PAGINATION -->
                @if ($students->hasPages())
                    <div class="pagination-area border-t border-white/10 px-6 py-5">
                        {{ $students->links() }}
                    </div>
                @endif

                <div class="border-t border-white/10 px-6 py-4 text-xs text-gray-500">
                    Showing {{ $students->firstItem() ?? 0 }}
                    to {{ $students->lastItem() ?? 0 }}
                    of {{ $students->total() }} students
                </div>

            </div>

            <!-- FOOTER -->
            <p class="page-footer mt-8 text-center text-xs">
                SKUL Attendance System &copy; {{ date('Y') }}
                <span class="mx-2 text-[#f28a3c]">|</span>
                Student Management
            </p>

        </div>
    </div>

</x-app-layout>
