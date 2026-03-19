<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Grade;
use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    private const CLASSES   = ['10-A','10-B','11-A','11-B','12-A','12-B'];
    private const SUBJECTS  = ['Mathematics','Science','English','History','Computer Science'];

    public function index(Request $request)
    {
        $query = Student::with(['grades', 'attendance']);

        if ($search = $request->string('search')->trim()->value()) {
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name',   'like', "%{$search}%")
                  ->orWhere('roll_number', 'like', "%{$search}%")
                  ->orWhere('email',       'like', "%{$search}%");
            });
        }

        if ($class = $request->string('class')->trim()->value()) {
            abort_if(!in_array($class, self::CLASSES), 422, 'Invalid class filter.');
            $query->where('class', $class);
        }

        if ($status = $request->string('status')->trim()->value()) {
            abort_if(!in_array($status, ['Active','Inactive','On Leave']), 422, 'Invalid status filter.');
            $query->where('status', $status);
        }

        $allowedSorts = ['first_name','last_name','roll_number','created_at'];
        $sortBy  = in_array($request->sort, $allowedSorts) ? $request->sort : 'first_name';
        $sortDir = $request->dir === 'desc' ? 'desc' : 'asc';
        $query->orderBy($sortBy, $sortDir);

        $students = $query->paginate(15)->withQueryString();

        $stats = [
            'total'       => Student::count(),
            'active'      => Student::where('status', 'Active')->count(),
            'avg_grade'   => round(Grade::avg('score') ?? 0, 1),
            'top_scorers' => 0,
        ];

        $classes = self::CLASSES;

        return view('students.index', compact('students', 'stats', 'classes'));
    }

    public function create()
    {
        $classes  = self::CLASSES;
        $subjects = self::SUBJECTS;
        return view('students.create', compact('classes', 'subjects'));
    }

    public function store(StoreStudentRequest $request)
    {
        $student = Student::create($request->validated());

        foreach (self::SUBJECTS as $subject) {
            Grade::create([
                'student_id'    => $student->id,
                'subject'       => $subject,
                'score'         => 0,
                'term'          => 'Term 1',
                'academic_year' => '2025-2026',
            ]);
        }

        return redirect()
            ->route('students.show', $student)
            ->with('success', "Student {$student->full_name} added successfully.");
    }

    public function show(Student $student)
    {
        $student->load([
            'grades',
            'attendance' => fn($q) => $q->orderBy('date', 'desc')->limit(60),
        ]);

        return view('students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        $student->load('grades');
        $classes  = self::CLASSES;
        $subjects = self::SUBJECTS;

        return view('students.edit', compact('student', 'classes', 'subjects'));
    }

    public function update(UpdateStudentRequest $request, Student $student)
    {
        $data = $request->safe()->except('grades');
        $student->update($data);

        if ($request->has('grades')) {
            foreach ($request->validated()['grades'] ?? [] as $gradeId => $score) {
                Grade::where('id', $gradeId)
                     ->where('student_id', $student->id)
                     ->update(['score' => $score]);
            }
        }

        return redirect()
            ->route('students.show', $student)
            ->with('success', "Student {$student->full_name} updated successfully.");
    }

    public function destroy(Student $student)
    {
        $name = $student->full_name;
        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('success', "Student \"{$name}\" has been deleted.");
    }
}
