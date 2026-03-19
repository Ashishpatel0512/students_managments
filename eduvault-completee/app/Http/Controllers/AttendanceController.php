<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Student;
use App\Http\Requests\StoreAttendanceRequest;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->date
            ? Carbon::parse($request->date)->startOfDay()
            : Carbon::today();

        // Prevent future attendance viewing
        if ($date->isFuture()) {
            return redirect()
                ->route('attendance.index', ['date' => Carbon::today()->toDateString()])
                ->with('info', 'Cannot view future attendance. Showing today.');
        }

        $classes = ['10-A','10-B','11-A','11-B','12-A','12-B'];

        $studentsQuery = Student::where('status', 'Active')->orderBy('first_name');
        if ($class = $request->string('class')->trim()->value()) {
            abort_if(!in_array($class, $classes), 422, 'Invalid class.');
            $studentsQuery->where('class', $class);
        }

        $students         = $studentsQuery->get();
        $attendanceToday  = Attendance::where('date', $date->toDateString())->get()->keyBy('student_id');

        // Monthly summary
        $summary = Attendance::selectRaw('student_id, COUNT(*) as total, SUM(status = "Present") as present')
            ->whereMonth('date', $date->month)
            ->whereYear('date',  $date->year)
            ->groupBy('student_id')
            ->get()->keyBy('student_id');

        return view('attendance.index', compact('students', 'date', 'attendanceToday', 'classes', 'summary'));
    }

    public function store(StoreAttendanceRequest $request)
    {
        $validated = $request->validated();

        foreach ($validated['attendance'] as $studentId => $status) {
            // Verify the student exists and is active
            $student = Student::where('id', $studentId)->where('status', 'Active')->first();
            if (!$student) continue;

            Attendance::updateOrCreate(
                ['student_id' => $studentId, 'date' => $validated['date']],
                [
                    'status'  => $status,
                    'remarks' => $validated['remarks'][$studentId] ?? null,
                ]
            );
        }

        return back()->with('success', 'Attendance saved for ' . Carbon::parse($validated['date'])->format('d M Y') . '.');
    }

    public function markAll(Request $request)
    {
        $request->validate([
            'date'   => ['required', 'date', 'before_or_equal:today'],
            'status' => ['required', 'in:Present,Absent'],
        ]);

        $students = Student::where('status', 'Active')->pluck('id');

        foreach ($students as $id) {
            Attendance::updateOrCreate(
                ['student_id' => $id, 'date' => $request->date],
                ['status' => $request->status]
            );
        }

        return back()->with('success', "All students marked {$request->status} for " . Carbon::parse($request->date)->format('d M Y') . '.');
    }
}
