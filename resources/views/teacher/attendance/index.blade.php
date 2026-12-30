<x-app-layout>
    <style>
        .attendance-page {
            min-height: 100vh;
            color: #fff;
            background:
                radial-gradient(ellipse at 15% 15%, rgba(112,45,64,.25), transparent 45%),
                radial-gradient(ellipse at 85% 65%, rgba(242,138,60,.12), transparent 40%),
                #090709;
        }

        .attendance-banner {
            border: 1px solid rgba(242,138,60,.25);
            border-radius: 26px;
            background: linear-gradient(120deg, rgba(112,45,64,.95), rgba(28,12,21,.97) 65%);
            box-shadow: 0 25px 70px rgba(0,0,0,.35);
        }

        .attendance-class {
            border: 1px solid rgba(255,255,255,.09);
            border-radius: 20px;
            background: rgba(21,16,20,.9);
            transition: transform .3s ease, border-color .3s ease, box-shadow .3s ease;
        }

        .attendance-class:hover {
            transform: translateY(-5px);
            border-color: rgba(242,138,60,.65);
            box-shadow: 0 18px 40px rgba(0,0,0,.3);
        }

        .attendance-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            border: 1px solid rgba(255,255,255,.12);
            background: #f28a3c;
            color: #160c10;
            transition: .3s ease;
        }

        .attendance-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(242,138,60,.2);
        }
    </style>

    <div class="attendance-page">
        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">

            <!-- PAGE HEADER -->
            <section class="attendance-banner p-7 sm:p-10">
                <div class="flex flex-col justify-between gap-6 sm:flex-row sm:items-center">

                    <div>
                        <div class="mb-5 inline-flex items-center gap-2 rounded-full border border-orange-300/20 bg-black/20 px-4 py-2 text-xs font-bold uppercase tracking-widest text-orange-200">
                            <span class="h-2 w-2 rounded-full bg-[#f28a3c]"></span>
                            SKUL | TEACHER WORKSPACE
                        </div>

                        <h1 class="text-3xl font-black tracking-tight sm:text-4xl">
                            Attendance Management
                        </h1>

                        <p class="mt-4 max-w-2xl text-sm leading-7 text-white/70">
                            Select one of your assigned classes to begin managing
                            student attendance records.
                        </p>
                    </div>

                    <a href="{{ route('teacher.dashboard') }}"
                       class="attendance-button rounded-xl px-5 py-3 text-sm font-extrabold">
                        <span aria-hidden="true">&larr;</span>
                        Back to Dashboard
                    </a>

                </div>
            </section>

            <!-- CLASS SELECTION -->
            <section class="mt-12">

                <div class="mb-7">
                    <p class="text-xs font-bold uppercase tracking-[.25em] text-[#f28a3c]">
                        ATTENDANCE WORKSPACE
                    </p>

                    <h2 class="mt-2 text-2xl font-black sm:text-3xl">
                        Select Your Class
                    </h2>

                    <p class="mt-3 text-sm leading-7 text-white/55">
                        Choose a class assigned to your teacher account.
                    </p>
                </div>

                @if($classes->isEmpty())

                    <div class="rounded-2xl border border-white/10 bg-[#151014]/90 px-6 py-14 text-center">
                        <div class="text-4xl text-[#f28a3c]">📚</div>

                        <h3 class="mt-5 text-xl font-bold">
                            No Active Classes Available
                        </h3>

                        <p class="mx-auto mt-3 max-w-lg text-sm leading-7 text-white/50">
                            You currently have no active classes assigned to your account.
                            Contact your administrator for assistance.
                        </p>
                    </div>

                @else

                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 xl:grid-cols-3">

                        @foreach($classes as $class)

                            <article class="attendance-class p-6">

                                <div class="flex items-start justify-between gap-4">

                                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-[#702d40]/30 text-[#f28a3c]">
                                        <svg class="h-7 w-7"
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

                                <h3 class="mt-6 text-xl font-bold">
                                    {{ $class->class_name }}
                                </h3>

                                <p class="mt-2 text-xs font-bold uppercase tracking-widest text-[#f28a3c]">
                                    {{ $class->class_identifier }}
                                </p>

                                <div class="mt-6 flex items-center justify-between border-t border-white/10 pt-5">

                                    <span class="text-sm text-white/50">
                                        Active Students
                                    </span>

                                    <span class="text-2xl font-black text-white">
                                        {{ $class->students_count }}
                                    </span>

                                </div>

                                <div class="mt-6">
                                    <span class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-orange-400/20 bg-orange-400/10 px-5 py-3 text-sm font-bold text-orange-300">
                                        Select Class
                                        <span aria-hidden="true">&rarr;</span>
                                    </span>
                                </div>

                            </article>

                        @endforeach

                    </div>

                @endif

            </section>

            <!-- FOOTER -->
            <footer class="mt-14 border-t border-white/10 py-7">
                <div class="flex flex-col items-center justify-between gap-3 text-center sm:flex-row sm:text-left">

                    <div>
                        <p class="text-lg font-black tracking-widest">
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
</x-app-layout>
