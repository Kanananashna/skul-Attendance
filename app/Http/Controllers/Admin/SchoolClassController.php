<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SchoolClassController extends Controller
{
    public function index()
    {
        $classes = SchoolClass::withCount([
            'students',
            'teachers',
        ])
            ->latest()
            ->paginate(10);

        $totalClasses = SchoolClass::count();

        $activeClasses = SchoolClass::where('status', 'active')
            ->count();

        $totalAssignedStudents = Student::whereNotNull('school_class_id')
            ->count();

        return view('admin.classes.index', compact(
            'classes',
            'totalClasses',
            'activeClasses',
            'totalAssignedStudents'
        ));
    }

    public function create()
    {
        return view('admin.classes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'class_name' => ['required', 'string', 'max:255'],
            'class_identifier' => [
                'required',
                'string',
                'max:255',
                'unique:school_classes,class_identifier',
            ],
            'description' => ['nullable', 'string', 'max:1000'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        SchoolClass::create($validated);

        return redirect()
            ->route('admin.classes.index')
            ->with('success', 'Class created successfully.');
    }

    public function edit(SchoolClass $class)
    {
        $teachers = User::where('role', 'teacher')
            ->orderBy('name')
            ->get();

        $assignedTeachers = $class->teachers()
            ->pluck('users.id')
            ->toArray();

        return view('admin.classes.edit', compact(
            'class',
            'teachers',
            'assignedTeachers'
        ));
    }

    public function update(Request $request, SchoolClass $class)
    {
        $validated = $request->validate([
            'class_name' => ['required', 'string', 'max:255'],
            'class_identifier' => [
                'required',
                'string',
                'max:255',
                Rule::unique('school_classes', 'class_identifier')
                    ->ignore($class->id),
            ],
            'description' => ['nullable', 'string', 'max:1000'],
            'status' => ['required', 'in:active,inactive'],
            'teachers' => ['nullable', 'array'],
            'teachers.*' => [
                'integer',
                Rule::exists('users', 'id')
                    ->where('role', 'teacher'),
            ],
        ]);

        // Update class information.
        $class->update([
            'class_name' => $validated['class_name'],
            'class_identifier' => $validated['class_identifier'],
            'description' => $validated['description'] ?? null,
            'status' => $validated['status'],
        ]);

        // Synchronize teacher assignments.
        $class->teachers()->sync($validated['teachers'] ?? []);

        return redirect()
            ->route('admin.classes.index')
            ->with('success', 'Class information and teacher assignments updated successfully.');
    }

    // View students assigned to a particular class.
    public function students(SchoolClass $class)
    {
        $students = Student::where('school_class_id', $class->id)
            ->latest()
            ->paginate(10);

        return view('admin.classes.students', compact(
            'class',
            'students'
        ));
    }

    public function destroy(SchoolClass $class)
    {
        if ($class->students()->exists()) {
            return redirect()
                ->route('admin.classes.index')
                ->with(
                    'error',
                    'This class cannot be deleted because it has students assigned to it.'
                );
        }

        $class->delete();

        return redirect()
            ->route('admin.classes.index')
            ->with('success', 'Class deleted successfully.');
    }
}
