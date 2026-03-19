<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Grade;
use App\Models\Attendance;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        $totalStudents = Student::count();
        $activeStudents = Student::where('status', 'Active')->count();
        $avgGrade = round(Grade::avg('score') ?? 0, 1);

        // Top performers (avg grade >= 80)
        $topPerformers = Student::with('grades')
            ->get()
            ->map(fn($s) => [...$s->toArray(), 'avg' => $s->average_grade, 'att' => $s->attendance_percentage])
            ->sortByDesc('avg')
            ->take(10);

        // At risk: low grade or low attendance
        $atRisk = Student::with(['grades', 'attendance'])->get()
            ->filter(fn($s) => $s->average_grade < 70 || $s->attendance_percentage < 75)
            ->values();

        // Attendance overall
        $totalAttRecords = Attendance::count();
        $presentRecords  = Attendance::where('status', 'Present')->count();
        $avgAttendance   = $totalAttRecords ? round(($presentRecords / $totalAttRecords) * 100, 1) : 0;

        // Class-wise breakdown
        $classBreakdown = Student::selectRaw('`class`, COUNT(*) as count')
            ->groupBy('class')->orderBy('class')->get();

        return view('reports.index', compact(
            'totalStudents', 'activeStudents', 'avgGrade',
            'topPerformers', 'atRisk', 'avgAttendance', 'classBreakdown'
        ));
    }
}
