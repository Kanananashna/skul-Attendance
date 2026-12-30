<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StudentController extends Controller
{
    /**
     * Display all registered students.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $students = Student::with('schoolClass')
            ->when($search, function ($query, $search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('first_name', 'like', "%{$search}%")
                        ->orWhere('middle_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->orWhere('admission_number', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $totalStudents = Student::count();
        $activeStudents = Student::where('status', 'active')->count();
        $inactiveStudents = Student::where('status', 'inactive')->count();

        return view('admin.students.index', compact(
            'students',
            'search',
            'totalStudents',
            'activeStudents',
            'inactiveStudents'
        ));
    }

    /**
     * Show the student registration form.
     */
    public function create()
    {
        return view('admin.students.create');
    }

    /**
     * Store a newly registered student.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'middle_name' => ['nullable', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'gender' => ['nullable', 'string', 'max:20'],
            'date_of_birth' => ['nullable', 'date', 'before_or_equal:today'],
            'guardian_name' => ['nullable', 'string', 'max:255'],
            'guardian_phone' => ['nullable', 'string', 'max:20'],
            'guardian_email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        $year = now()->year;
        $prefix = 'SKUL/' . $year . '/';

        $student = DB::transaction(function () use ($validated, $prefix) {
            $latestAdmissionNumber = Student::where(
                'admission_number',
                'like',
                $prefix . '%'
            )
                ->orderByDesc('admission_number')
                ->value('admission_number');

            $nextNumber = $latestAdmissionNumber
                ? ((int) substr($latestAdmissionNumber, -4)) + 1
                : 1;

            $admissionNumber = $prefix . str_pad(
                $nextNumber,
                4,
                '0',
                STR_PAD_LEFT
            );

            return Student::create(array_merge($validated, [
                'admission_number' => $admissionNumber,
            ]));
        });

        return redirect()
            ->route('admin.students.index')
            ->with(
                'success',
                'Student registered successfully. Admission Number: ' .
                $student->admission_number
            );
    }

    /**
     * Show the form for editing a student.
     */
    public function edit(Student $student)
    {
        $classes = SchoolClass::where('status', 'active')
            ->orderBy('class_name')
            ->get();

        return view('admin.students.edit', compact('student', 'classes'));
    }

    /**
     * Update an existing student.
     */
    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'middle_name' => ['nullable', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'gender' => ['nullable', 'string', 'max:20'],
            'date_of_birth' => ['nullable', 'date', 'before_or_equal:today'],
            'guardian_name' => ['nullable', 'string', 'max:255'],
            'guardian_phone' => ['nullable', 'string', 'max:20'],
            'guardian_email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', 'in:active,inactive'],
            'school_class_id' => [
                'nullable',
                'exists:school_classes,id',
            ],
        ]);

        $student->update($validated);

        return redirect()
            ->route('admin.students.index')
            ->with('success', 'Student information updated successfully.');
    }

    /**
     * Delete a student record.
     */
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()
            ->route('admin.students.index')
            ->with('success', 'Student record deleted successfully.');
    }
}
