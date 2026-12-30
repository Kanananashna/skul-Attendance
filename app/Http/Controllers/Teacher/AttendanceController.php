<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    /**
     * Display classes assigned to the logged-in teacher.
     */
    public function index(): View
    {
        $teacher = auth()->user();

        $classes = $teacher->schoolClasses()
            ->where('school_classes.status', 'active')
            ->withCount([
                'students' => function ($query) {
                    $query->where('status', 'active');
                },
            ])
            ->orderBy('class_name')
            ->get();

        return view('teacher.attendance.index', compact('classes'));
    }
}
