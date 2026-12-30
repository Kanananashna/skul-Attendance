<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the teacher dashboard.
     */
    public function index(): View
    {
        $teacher = auth()->user();

        $classes = $teacher->schoolClasses()
            ->withCount('students')
            ->orderBy('class_name')
            ->get();

        $totalAssignedClasses = $classes->count();

        return view('teacher.dashboard', compact(
            'classes',
            'totalAssignedClasses'
        ));
    }
}
