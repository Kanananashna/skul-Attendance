<x-app-layout>
    <style>
        :root {
            --skul-burgundy: #702d40;
            --skul-burgundy-dark: #351522;
            --skul-orange: #f28a3c;
            --skul-black: #090709;
            --skul-surface: #151014;
        }

        .class-page {
            position: relative;
            isolation: isolate;
            min-height: 100vh;
            padding: 40px 20px;
            overflow: hidden;
            color: #fff;
            background:
                radial-gradient(circle at 10% 10%, rgba(112,45,64,.25), transparent 35%),
                radial-gradient(circle at 90% 80%, rgba(242,138,60,.12), transparent 30%),
                #090709;
        }

        .class-container {
            position: relative;
            z-index: 2;
            max-width: 1250px;
            margin: auto;
        }

        .class-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 28px;
        }

        .class-header h1 {
            color: #fff;
            font-size: 30px;
            font-weight: 800;
        }

        .class-header p {
            margin-top: 6px;
            color: #b9adb4;
        }

        .class-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 11px 18px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 800;
            text-decoration: none;
            transition: .2s ease;
        }

        .btn-primary {
            background: linear-gradient(135deg, #f28a3c, #d96a25);
            color: #170d08;
        }

        .btn-secondary {
            border: 1px solid rgba(255,255,255,.15);
            background: rgba(255,255,255,.05);
            color: #eee;
        }

        .class-btn:hover {
            transform: translateY(-2px);
        }

        .class-summary {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 28px;
        }

        .summary-card {
            padding: 22px;
            border: 1px solid rgba(255,255,255,.09);
            border-radius: 15px;
            background: rgba(21,16,20,.88);
        }

        .summary-card span {
            display: block;
            margin-bottom: 9px;
            color: #b9adb4;
            font-size: 12px;
            font-weight: 700;
        }

        .summary-card strong {
            color: #fff;
            font-size: 27px;
            font-weight: 800;
        }

        .summary-card small {
            display: block;
            margin-top: 5px;
            color: #91858d;
            font-size: 11px;
        }

        .class-panel {
            overflow: hidden;
            border: 1px solid rgba(255,255,255,.1);
            border-radius: 17px;
            background: rgba(21,16,20,.92);
            box-shadow: 0 20px 60px rgba(0,0,0,.3);
        }

        .panel-heading {
            padding: 24px;
            border-bottom: 1px solid rgba(255,255,255,.08);
        }

        .panel-heading h2 {
            color: #fff;
            font-size: 19px;
            font-weight: 800;
        }

        .panel-heading p {
            margin-top: 5px;
            color: #a99ba3;
            font-size: 12px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        .student-table {
            width: 100%;
            min-width: 850px;
            border-collapse: collapse;
        }

        .student-table th {
            padding: 16px 20px;
            background: rgba(255,255,255,.035);
            color: #c7b8c0;
            font-size: 11px;
            font-weight: 800;
            text-align: left;
            text-transform: uppercase;
            letter-spacing: .06em;
        }

        .student-table td {
            padding: 17px 20px;
            border-top: 1px solid rgba(255,255,255,.06);
            color: #e9e1e5;
            font-size: 13px;
        }

        .student-table tr:hover td {
            background: rgba(255,255,255,.025);
        }

        .student-name {
            color: #fff;
            font-weight: 800;
        }

        .admission-number {
            color: #f2a36a;
            font-weight: 700;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
        }

        .status-active {
            background: rgba(46,180,112,.13);
            color: #70e0a3;
        }

        .status-inactive {
            background: rgba(255,90,90,.12);
            color: #ff9999;
        }

        .empty-state {
            padding: 55px 20px;
            text-align: center;
            color: #b9adb4;
        }

        .empty-state strong {
            display: block;
            margin-bottom: 8px;
            color: #fff;
            font-size: 17px;
        }

        .pagination-wrapper {
            padding: 20px;
            border-top: 1px solid rgba(255,255,255,.07);
        }

        .pagination-wrapper nav p,
        .pagination-wrapper nav span {
            color: #c7b8c0 !important;
        }

        .pagination-wrapper a {
            color: #f28a3c !important;
        }

        @media(max-width: 700px) {
            .class-page {
                padding: 28px 13px;
            }

            .class-header h1 {
                font-size: 25px;
            }

            .class-summary {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="class-page">
        <div class="class-container">

            <div class="class-header">
                <div>
                    <h1>Class Students</h1>
                    <p>View all students assigned to this class.</p>
                </div>

                <a href="{{ route('admin.classes.index') }}"
                   class="class-btn btn-secondary">
                    ← Back to Classes
                </a>
            </div>

            <div class="class-summary">
                <div class="summary-card">
                    <span>CLASS NAME</span>
                    <strong style="font-size: 21px;">
                        {{ $class->class_name }}
                    </strong>
                    <small>Registered class name</small>
                </div>

                <div class="summary-card">
                    <span>CLASS IDENTIFIER</span>
                    <strong style="font-size: 21px;">
                        {{ $class->class_identifier }}
                    </strong>
                    <small>Unique class reference</small>
                </div>

                <div class="summary-card">
                    <span>ASSIGNED STUDENTS</span>
                    <strong>{{ $students->total() }}</strong>
                    <small>Total students in this class</small>
                </div>
            </div>

            <div class="class-panel">
                <div class="panel-heading">
                    <h2>Registered Students</h2>
                    <p>
                        Students currently assigned to
                        {{ $class->class_name }}.
                    </p>
                </div>

                @if ($students->count())
                    <div class="table-wrapper">
                        <table class="student-table">
                            <thead>
                                <tr>
                                    <th>Admission Number</th>
                                    <th>Student Name</th>
                                    <th>Gender</th>
                                    <th>Date of Birth</th>
                                    <th>Guardian</th>
                                    <th>Status</th>
                                    <th>Registered</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($students as $student)
                                    <tr>
                                        <td class="admission-number">
                                            {{ $student->admission_number }}
                                        </td>

                                        <td class="student-name">
                                            {{ $student->full_name }}
                                        </td>

                                        <td>
                                            {{ $student->gender ?: '—' }}
                                        </td>

                                        <td>
                                            {{ $student->date_of_birth
                                                ? $student->date_of_birth->format('d M Y')
                                                : '—' }}
                                        </td>

                                        <td>
                                            {{ $student->guardian_name ?: '—' }}
                                        </td>

                                        <td>
                                            <span class="status-badge
                                                {{ $student->status === 'active'
                                                    ? 'status-active'
                                                    : 'status-inactive' }}">
                                                {{ ucfirst($student->status) }}
                                            </span>
                                        </td>

                                        <td>
                                            {{ $student->created_at->format('d M Y') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="pagination-wrapper">
                        {{ $students->links() }}
                    </div>
                @else
                    <div class="empty-state">
                        <strong>No Students Assigned</strong>
                        There are currently no students assigned to
                        {{ $class->class_name }}.
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
