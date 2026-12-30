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
            background: linear-gradient(90deg,transparent,rgba(242,138,60,.15),rgba(242,138,60,.9),transparent);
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

        .meteor:nth-child(1) {top:8%;left:12%;animation-duration:7s;}
        .meteor:nth-child(2) {top:22%;left:70%;animation-duration:9s;animation-delay:2s;}
        .meteor:nth-child(3) {top:48%;left:35%;animation-duration:8s;animation-delay:4s;}
        .meteor:nth-child(4) {top:65%;left:85%;animation-duration:10s;animation-delay:1s;}
        .meteor:nth-child(5) {top:82%;left:18%;animation-duration:8s;animation-delay:5s;}
        .meteor:nth-child(6) {top:35%;left:92%;animation-duration:11s;animation-delay:3s;}

        @keyframes meteor-fall {
            0% {opacity:0;transform:translate(0,0) rotate(-35deg);}
            8% {opacity:.85;}
            35% {opacity:.7;}
            55%,100% {opacity:0;transform:translate(-300px,300px) rotate(-35deg);}
        }

        .page-eyebrow {
            color:var(--skul-orange);
            letter-spacing:.24em;
            font-size:11px;
            font-weight:800;
        }

        .page-title {
            color:#fff;
            letter-spacing:-.035em;
            text-shadow:0 0 25px rgba(112,45,64,.35);
        }

        .page-description {color:#b8aeb5;}

        .back-button {
            border:1px solid rgba(255,255,255,.13);
            background:rgba(255,255,255,.045);
            color:#f5eaf0;
            transition:.3s ease;
        }

        .back-button:hover {
            background:var(--skul-burgundy);
            border-color:var(--skul-orange);
            transform:translateY(-2px);
        }

        .student-form {
            position:relative;
            overflow:hidden;
            border:1px solid rgba(196,119,145,.22);
            border-radius:24px;
            background:rgba(20,14,21,.94);
            box-shadow:0 25px 80px rgba(0,0,0,.42),0 0 35px rgba(112,45,64,.10);
            backdrop-filter:blur(16px);
        }

        .student-form::before {
            content:"";
            position:absolute;
            top:0;
            left:8%;
            right:8%;
            height:1px;
            background:linear-gradient(90deg,transparent,var(--skul-orange),var(--skul-burgundy),transparent);
            opacity:.85;
        }

        .form-section {
            padding:30px;
            border-bottom:1px solid rgba(255,255,255,.07);
        }

        .section-heading {
            color:#fff;
            font-size:19px;
            font-weight:750;
        }

        .section-description {
            color:#a99ca6;
            font-size:13px;
            margin-top:5px;
        }

        .section-marker {
            display:inline-block;
            width:7px;
            height:7px;
            margin-right:9px;
            border-radius:50%;
            background:var(--skul-orange);
            box-shadow:0 0 10px rgba(242,138,60,.8);
        }

        .student-label {
            display:block;
            margin-bottom:9px;
            color:#e9dfe6;
            font-size:13px;
            font-weight:650;
        }

        .student-input {
            width:100%;
            border:1px solid rgba(255,255,255,.12);
            border-radius:11px;
            background:#0d0a0f;
            color:#fff;
            padding:13px 15px;
            font-size:14px;
            transition:border-color .25s ease,box-shadow .25s ease,background .25s ease;
            color-scheme:dark;
        }

        .student-input::placeholder {color:#80747e;}

        .student-input:focus {
            outline:none;
            border-color:var(--skul-orange);
            background:#130d13;
            box-shadow:0 0 0 3px rgba(242,138,60,.12);
        }

        .student-input option {
            background:#151016;
            color:#fff;
        }

        .student-input:disabled {
            opacity:.7;
            cursor:not-allowed;
        }

        textarea.student-input {
            resize:vertical;
            min-height:110px;
        }

        .validation-box {
            border:1px solid rgba(248,113,113,.3);
            background:rgba(127,29,29,.15);
            color:#fecaca;
            border-radius:14px;
        }

        .form-actions {
            display:flex;
            justify-content:flex-end;
            gap:12px;
            padding:23px 30px;
            background:rgba(0,0,0,.2);
        }

        .cancel-button {
            border:1px solid rgba(255,255,255,.17);
            background:rgba(255,255,255,.04);
            color:#e8dfe6;
            transition:.3s ease;
        }

        .cancel-button:hover {
            background:rgba(255,255,255,.12);
            border-color:rgba(255,255,255,.3);
        }

        .register-button {
            position:relative;
            overflow:hidden;
            border:1px solid rgba(255,255,255,.2);
            background:linear-gradient(115deg,#e8792e,#f28a3c,#ffad61);
            color:#21100a;
            box-shadow:0 7px 22px rgba(242,138,60,.2);
            transition:transform .3s ease,box-shadow .3s ease;
        }

        .register-button::before {
            content:"";
            position:absolute;
            top:-50%;
            left:-80%;
            width:45%;
            height:200%;
            transform:rotate(25deg);
            background:linear-gradient(90deg,transparent,rgba(255,255,255,.55),transparent);
            transition:left .65s ease;
        }

        .register-button:hover::before {left:140%;}

        .register-button:hover {
            transform:translateY(-3px);
            box-shadow:0 12px 30px rgba(242,138,60,.35);
        }

        .page-footer {
            color:#847783;
            letter-spacing:.04em;
        }

        @media(max-width:640px) {
            .student-page {padding-top:35px;padding-bottom:35px;}
            .form-section {padding:23px 18px;}
            .form-actions {flex-direction:column-reverse;padding:20px 18px;}
            .form-actions a,.form-actions button {width:100%;}
        }

        @media(prefers-reduced-motion:reduce) {
            *,*::before,*::after {
                animation-duration:.01ms!important;
                animation-iteration-count:1!important;
                transition-duration:.01ms!important;
            }
        }
    </style>

    <div class="student-page">

        <div class="ambient-glow glow-one"></div>
        <div class="ambient-glow glow-two"></div>

        <div class="meteor-field" aria-hidden="true">
            <span class="meteor"></span>
            <span class="meteor"></span>
            <span class="meteor"></span>
            <span class="meteor"></span>
            <span class="meteor"></span>
            <span class="meteor"></span>
        </div>

        <div class="relative z-10 mx-auto max-w-5xl">

            <!-- PAGE HEADER -->
            <div class="mb-9 flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">

                <div>
                    <p class="page-eyebrow uppercase">
                        SKUL | Student Management
                    </p>

                    <h1 class="page-title mt-3 text-3xl font-extrabold sm:text-4xl">
                        Update Student Information
                    </h1>

                    <p class="page-description mt-3 max-w-xl text-sm leading-6">
                        Review and update the student's personal,
                        guardian, class and residential information.
                    </p>
                </div>

                <a href="{{ route('admin.students.index') }}"
                   class="back-button inline-flex items-center justify-center rounded-xl px-5 py-3 text-sm font-semibold">
                    &larr; Back to Students
                </a>

            </div>

            <!-- STUDENT DETAILS -->
            <div class="mb-6 rounded-xl border border-white/10 bg-white/[0.04] p-5">

                <p class="text-xs font-bold uppercase tracking-widest text-orange-400">
                    Student Admission Number
                </p>

                <p class="mt-2 text-xl font-extrabold text-white">
                    {{ $student->admission_number }}
                </p>

                <p class="mt-1 text-xs text-gray-400">
                    Admission number is automatically generated and cannot be changed.
                </p>

            </div>

            <!-- VALIDATION ERRORS -->
            @if ($errors->any())
                <div class="validation-box mb-6 p-5">

                    <p class="font-bold">
                        Please correct the following errors:
                    </p>

                    <ul class="mt-3 list-inside list-disc space-y-1 text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                </div>
            @endif

            <!-- EDIT FORM -->
            <form action="{{ route('admin.students.update', $student) }}"
                  method="POST"
                  class="student-form">

                @csrf
                @method('PUT')

                <!-- PERSONAL INFORMATION -->
                <div class="form-section">

                    <div class="mb-7">
                        <h2 class="section-heading">
                            <span class="section-marker"></span>
                            Personal Information
                        </h2>

                        <p class="section-description">
                            Basic identification and personal details.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                        <div>
                            <label for="first_name" class="student-label">
                                First Name <span class="text-orange-400">*</span>
                            </label>

                            <input type="text"
                                   name="first_name"
                                   id="first_name"
                                   value="{{ old('first_name', $student->first_name) }}"
                                   required
                                   autofocus
                                   class="student-input">
                        </div>

                        <div>
                            <label for="middle_name" class="student-label">
                                Middle Name
                            </label>

                            <input type="text"
                                   name="middle_name"
                                   id="middle_name"
                                   value="{{ old('middle_name', $student->middle_name) }}"
                                   class="student-input"
                                   placeholder="Enter middle name (optional)">
                        </div>

                        <div>
                            <label for="last_name" class="student-label">
                                Last Name <span class="text-orange-400">*</span>
                            </label>

                            <input type="text"
                                   name="last_name"
                                   id="last_name"
                                   value="{{ old('last_name', $student->last_name) }}"
                                   required
                                   class="student-input">
                        </div>

                        <div>
                            <label for="gender" class="student-label">
                                Gender
                            </label>

                            <select name="gender" id="gender" class="student-input">

                                <option value="">Select gender</option>

                                <option value="Male"
                                    @selected(old('gender', $student->gender) === 'Male')>
                                    Male
                                </option>

                                <option value="Female"
                                    @selected(old('gender', $student->gender) === 'Female')>
                                    Female
                                </option>

                                <option value="Other"
                                    @selected(old('gender', $student->gender) === 'Other')>
                                    Other
                                </option>

                            </select>
                        </div>

                        <div>
                            <label for="date_of_birth" class="student-label">
                                Date of Birth
                            </label>

                            <input type="date"
                                   name="date_of_birth"
                                   id="date_of_birth"
                                   value="{{ old('date_of_birth', $student->date_of_birth ? \Illuminate\Support\Carbon::parse($student->date_of_birth)->format('Y-m-d') : '') }}"
                                   max="{{ date('Y-m-d') }}"
                                   class="student-input">
                        </div>

                        <div>
                            <label for="status" class="student-label">
                                Student Status <span class="text-orange-400">*</span>
                            </label>

                            <select name="status"
                                    id="status"
                                    required
                                    class="student-input">

                                <option value="active"
                                    @selected(old('status', $student->status) === 'active')>
                                    Active
                                </option>

                                <option value="inactive"
                                    @selected(old('status', $student->status) === 'inactive')>
                                    Inactive
                                </option>

                            </select>
                        </div>

                    </div>
                </div>

                <!-- CLASS ASSIGNMENT -->
                <div class="form-section">

                    <div class="mb-7">
                        <h2 class="section-heading">
                            <span class="section-marker"></span>
                            Class Assignment
                        </h2>

                        <p class="section-description">
                            Assign this student to a class or change their current class.
                        </p>
                    </div>

                    <div>
                        <label for="school_class_id" class="student-label">
                            Assigned Class
                        </label>

                        <select name="school_class_id"
                                id="school_class_id"
                                class="student-input">

                            <option value="">Not Assigned</option>

                            @foreach ($classes as $class)
                                <option value="{{ $class->id }}"
                                    @selected(
                                        (string) old('school_class_id', $student->school_class_id)
                                        === (string) $class->id
                                    )>
                                    {{ $class->class_name }}
                                    ({{ $class->class_identifier }})
                                </option>
                            @endforeach

                        </select>

                        <p class="mt-2 text-xs text-gray-400">
                            You can change the student's class at any time.
                        </p>

                        @if ($classes->isEmpty())
                            <p class="mt-3 text-sm text-orange-300">
                                No active classes are currently available.
                                Create a class before assigning this student.
                            </p>
                        @endif
                    </div>

                </div>

                <!-- GUARDIAN INFORMATION -->
                <div class="form-section">

                    <div class="mb-7">
                        <h2 class="section-heading">
                            <span class="section-marker"></span>
                            Parent / Guardian Information
                        </h2>

                        <p class="section-description">
                            Contact details for the student's parent or guardian.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                        <div>
                            <label for="guardian_name" class="student-label">
                                Guardian Full Name
                            </label>

                            <input type="text"
                                   name="guardian_name"
                                   id="guardian_name"
                                   value="{{ old('guardian_name', $student->guardian_name) }}"
                                   class="student-input"
                                   placeholder="Enter guardian's name">
                        </div>

                        <div>
                            <label for="guardian_phone" class="student-label">
                                Guardian Phone
                            </label>

                            <input type="tel"
                                   name="guardian_phone"
                                   id="guardian_phone"
                                   value="{{ old('guardian_phone', $student->guardian_phone) }}"
                                   class="student-input"
                                   placeholder="e.g. 0712345678">
                        </div>

                        <div class="md:col-span-2">
                            <label for="guardian_email" class="student-label">
                                Guardian Email Address
                            </label>

                            <input type="email"
                                   name="guardian_email"
                                   id="guardian_email"
                                   value="{{ old('guardian_email', $student->guardian_email) }}"
                                   class="student-input"
                                   placeholder="example@email.com">
                        </div>

                    </div>
                </div>

                <!-- RESIDENTIAL INFORMATION -->
                <div class="form-section border-b-0">

                    <div class="mb-7">
                        <h2 class="section-heading">
                            <span class="section-marker"></span>
                            Residential Information
                        </h2>

                        <p class="section-description">
                            Where the student currently resides.
                        </p>
                    </div>

                    <div>
                        <label for="address" class="student-label">
                            Residential Address
                        </label>

                        <textarea name="address"
                                  id="address"
                                  rows="3"
                                  class="student-input"
                                  placeholder="Enter residential address">{{ old('address', $student->address) }}</textarea>
                    </div>

                </div>

                <!-- ACTIONS -->
                <div class="form-actions">

                    <a href="{{ route('admin.students.index') }}"
                       class="cancel-button inline-flex items-center justify-center rounded-xl px-6 py-3 text-sm font-bold">
                        Cancel
                    </a>

                    <button type="submit"
                            class="register-button inline-flex items-center justify-center rounded-xl px-7 py-3 text-sm font-extrabold">

                        Save Changes
                        <span class="ml-2">&rarr;</span>

                    </button>

                </div>

            </form>

            <p class="page-footer mt-8 text-center text-xs">
                SKUL Attendance System &copy; {{ date('Y') }}
                <span class="mx-2 text-[#f28a3c]">|</span>
                Student Management
            </p>

        </div>
    </div>

</x-app-layout>
