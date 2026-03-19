<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use App\Models\Student;
use App\Http\Requests\UpdateGradeRequest;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    private const VALID_TERMS = ['Term 1', 'Term 2', 'Final'];
    private const CLASSES     = ['10-A','10-B','11-A','11-B','12-A','12-B'];

    public function index(Request $request)
    {
        $term  = in_array($request->term, self::VALID_TERMS) ? $request->term : 'Term 1';
        $class = $request->string('class')->trim()->value();

        if ($class && !in_array($class, self::CLASSES)) {
            abort(422, 'Invalid class.');
        }

        $subjects = Grade::select('subject')->distinct()->orderBy('subject')->pluck('subject');
        $terms    = collect(self::VALID_TERMS);
        $classes  = self::CLASSES;

        $students = Student::with(['grades' => fn($q) => $q->where('term', $term)])
            ->when($class, fn($q) => $q->where('class', $class))
            ->orderBy('first_name')
            ->get();

        $distribution     = ['A' => 0, 'B' => 0, 'C' => 0, 'D' => 0, 'F' => 0];
        $subjectAverages  = [];

        foreach ($students as $s) {
            $avg = $s->grades->avg('score') ?? 0;
            if ($avg >= 90)     $distribution['A']++;
            elseif ($avg >= 80) $distribution['B']++;
            elseif ($avg >= 70) $distribution['C']++;
            elseif ($avg >= 60) $distribution['D']++;
            else                $distribution['F']++;
        }

        $subjectAverages = Grade::where('term', $term)
            ->selectRaw('subject, AVG(score) as avg_score')
            ->groupBy('subject')
            ->pluck('avg_score', 'subject');

        return view('grades.index', compact(
            'students', 'subjects', 'terms', 'classes',
            'term', 'distribution', 'subjectAverages'
        ));
    }

    public function update(UpdateGradeRequest $request, Grade $grade)
    {
        $grade->update($request->validated());

        if ($request->expectsJson()) {
            return response()->json([
                'success'     => true,
                'score'       => $grade->score,
                'grade_label' => $grade->grade_label,
            ]);
        }

        return back()->with('success', "Grade updated for {$grade->subject}.");
    }
}
