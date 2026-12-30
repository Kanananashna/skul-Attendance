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
            padding: 45px 20px;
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
            max-width: 900px;
            margin: auto;
        }

        .class-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .class-header h1 {
            font-size: 30px;
            font-weight: 800;
            color: #fff;
        }

        .class-header p {
            margin-top: 6px;
            color: #b9adb4;
        }

        .class-panel {
            padding: 30px;
            border: 1px solid rgba(255,255,255,.1);
            border-radius: 18px;
            background: rgba(21,16,20,.92);
            box-shadow: 0 20px 60px rgba(0,0,0,.35);
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 22px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 9px;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-group label {
            color: #f4eaf0;
            font-size: 13px;
            font-weight: 700;
        }

        .class-input {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid rgba(255,255,255,.15);
            border-radius: 9px;
            background: #080609 !important;
            color: #fff !important;
            outline: none;
        }

        .class-input:focus {
            border-color: var(--skul-orange);
            box-shadow: 0 0 0 3px rgba(242,138,60,.12);
        }

        .class-input option {
            background: #080609;
            color: #fff;
        }

        textarea.class-input {
            min-height: 120px;
            resize: vertical;
        }

        .form-hint {
            color: #a99ba3;
            font-size: 12px;
        }

        .field-error {
            color: #ff8b8b;
            font-size: 12px;
        }

        .error-panel {
            margin-bottom: 22px;
            padding: 14px 18px;
            border: 1px solid rgba(255,90,90,.3);
            border-radius: 10px;
            background: rgba(160,30,30,.12);
            color: #ffb0b0;
        }

        /* TEACHER ASSIGNMENT */
        .teacher-section {
            grid-column: 1 / -1;
            margin-top: 8px;
            padding: 22px;
            border: 1px solid rgba(242,138,60,.2);
            border-radius: 13px;
            background: rgba(8,6,9,.65);
        }

        .teacher-section h3 {
            margin-bottom: 7px;
            color: #fff;
            font-size: 17px;
            font-weight: 800;
        }

        .teacher-description {
            margin-bottom: 18px;
            color: #a99ba3;
            font-size: 12px;
            line-height: 1.6;
        }

        .teacher-list {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .teacher-option {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px;
            border: 1px solid rgba(255,255,255,.1);
            border-radius: 10px;
            background: rgba(255,255,255,.035);
            cursor: pointer;
            transition: .2s ease;
        }

        .teacher-option:hover {
            border-color: rgba(242,138,60,.55);
            background: rgba(242,138,60,.07);
        }

        .teacher-option input {
            width: 17px;
            height: 17px;
            flex-shrink: 0;
            accent-color: var(--skul-orange);
            cursor: pointer;
        }

        .teacher-info {
            display: flex;
            flex-direction: column;
            gap: 4px;
            min-width: 0;
        }

        .teacher-name {
            color: #fff;
            font-size: 13px;
            font-weight: 700;
        }

        .teacher-email {
            color: #a99ba3;
            font-size: 11px;
            overflow-wrap: anywhere;
        }

        .empty-teachers {
            padding: 18px;
            border: 1px dashed rgba(255,255,255,.15);
            border-radius: 10px;
            color: #b9adb4;
            font-size: 13px;
            text-align: center;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 28px;
            padding-top: 22px;
            border-top: 1px solid rgba(255,255,255,.1);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 20px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 800;
            text-decoration: none;
            transition: .2s ease;
            cursor: pointer;
        }

        .btn-primary {
            border: none;
            background: linear-gradient(135deg, #f28a3c, #d96a25);
            color: #170d08;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 22px rgba(242,138,60,.2);
        }

        .btn-secondary {
            border: 1px solid rgba(255,255,255,.15);
            background: rgba(255,255,255,.05);
            color: #eee;
        }

        .btn-secondary:hover {
            background: rgba(255,255,255,.1);
        }

        @media(max-width: 640px) {
            .class-page {
                padding: 30px 14px;
            }

            .class-panel {
                padding: 20px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-group.full-width,
            .teacher-section {
                grid-column: auto;
            }

            .class-header h1 {
                font-size: 25px;
            }

            .teacher-list {
                grid-template-columns: 1fr;
            }

            .form-actions {
                flex-direction: column-reverse;
            }

            .form-actions .btn {
                width: 100%;
            }
        }
    </style>

    <div class="class-page">
        <div class="class-container">

            <div class="class-header">
                <div>
                    <h1>Edit Class</h1>
                    <p>Update class information and assign teachers.</p>
                </div>

                <a href="{{ route('admin.classes.index') }}"
                   class="btn btn-secondary">
                    ← Back to Classes
                </a>
            </div>

            @if ($errors->any())
                <div class="error-panel">
                    <strong>Please correct the following errors:</strong>
                    <ul style="margin-top: 8px; padding-left: 20px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="class-panel">
                <form action="{{ route('admin.classes.update', $class) }}"
                      method="POST">

                    @csrf
                    @method('PUT')

                    <div class="form-grid">

                        {{-- CLASS NAME --}}
                        <div class="form-group">
                            <label for="class_name">Class Name *</label>

                            <input
                                type="text"
                                id="class_name"
                                name="class_name"
                                class="class-input"
                                value="{{ old('class_name', $class->class_name) }}"
                                placeholder="e.g. Grade 1"
                                required
                            >

                            @error('class_name')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- CLASS IDENTIFIER --}}
                        <div class="form-group">
                            <label for="class_identifier">Class Identifier *</label>

                            <input
                                type="text"
                                id="class_identifier"
                                name="class_identifier"
                                class="class-input"
                                value="{{ old('class_identifier', $class->class_identifier) }}"
                                placeholder="e.g. GRADE-1-A"
                                required
                            >

                            <span class="form-hint">
                                Must be unique across all classes.
                            </span>

                            @error('class_identifier')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- CLASS STATUS --}}
                        <div class="form-group">
                            <label for="status">Class Status *</label>

                            <select
                                id="status"
                                name="status"
                                class="class-input"
                                required
                            >
                                <option value="active"
                                    {{ old('status', $class->status) === 'active' ? 'selected' : '' }}>
                                    Active
                                </option>

                                <option value="inactive"
                                    {{ old('status', $class->status) === 'inactive' ? 'selected' : '' }}>
                                    Inactive
                                </option>
                            </select>

                            @error('status')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- DESCRIPTION --}}
                        <div class="form-group full-width">
                            <label for="description">Description</label>

                            <textarea
                                id="description"
                                name="description"
                                class="class-input"
                                placeholder="Enter an optional class description..."
                            >{{ old('description', $class->description) }}</textarea>

                            @error('description')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- TEACHER ASSIGNMENT --}}
                        <div class="teacher-section">

                            <h3>Assign Teachers</h3>

                            <p class="teacher-description">
                                Select one or more teachers responsible for this class.
                                Existing assignments are automatically selected.
                            </p>

                            @if ($teachers->isNotEmpty())

                                <div class="teacher-list">

                                    @foreach ($teachers as $teacher)

                                        <label class="teacher-option">

                                            <input
                                                type="checkbox"
                                                name="teachers[]"
                                                value="{{ $teacher->id }}"
                                                {{ in_array(
                                                    $teacher->id,
                                                    old('teachers', $assignedTeachers)
                                                ) ? 'checked' : '' }}
                                            >

                                            <span class="teacher-info">
                                                <span class="teacher-name">
                                                    {{ $teacher->name }}
                                                </span>

                                                <span class="teacher-email">
                                                    {{ $teacher->email }}
                                                </span>
                                            </span>

                                        </label>

                                    @endforeach

                                </div>

                            @else

                                <div class="empty-teachers">
                                    No teacher accounts are available.
                                    Create teacher accounts under User Management first.
                                </div>

                            @endif

                            @error('teachers')
                                <span class="field-error">{{ $message }}</span>
                            @enderror

                            @error('teachers.*')
                                <span class="field-error">{{ $message }}</span>
                            @enderror

                        </div>

                    </div>

                    {{-- FORM ACTIONS --}}
                    <div class="form-actions">

                        <a href="{{ route('admin.classes.index') }}"
                           class="btn btn-secondary">
                            Cancel
                        </a>

                        <button type="submit" class="btn btn-primary">
                            Update Class
                        </button>

                    </div>

                </form>
            </div>

        </div>
    </div>
</x-app-layout>
