<?php

namespace App\Http\Controllers;

use App\Models\Evaluation;
use App\Models\Teacher;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TeacherEvaluationController extends Controller
{
    /**
     * Display evaluations associated with the logged-in teacher.
     */
    public function index(): View
    {
        $user = Auth::user();

        $teacher = Teacher::where(
            'user_id',
            $user->id
        )->firstOrFail();

        $evaluations = Evaluation::with([
            'deployment.studentTeacher',
            'deployment.partnerSchool',
            'scores.criterion',
        ])
            ->whereHas(
                'deployment',
                function ($query) use ($teacher) {
                    $query->where(
                        'teacher_id',
                        $teacher->id
                    );
                }
            )
            ->latest('evaluation_date')
            ->paginate(10);

        return view(
            'teacher_evaluations.index',
            compact(
                'teacher',
                'evaluations'
            )
        );
    }

    /**
     * Display a specific evaluation belonging to the logged-in teacher.
     */
    public function show(
        Evaluation $evaluation
    ): View {
        $user = Auth::user();

        $teacher = Teacher::where(
            'user_id',
            $user->id
        )->firstOrFail();

        if (
            !$evaluation->deployment ||
            $evaluation->deployment->teacher_id !== $teacher->id
        ) {
            abort(403);
        }

        $evaluation->load([
            'deployment.studentTeacher',
            'deployment.partnerSchool',
            'deployment.teacher',
            'scores.criterion',
            'evaluator',
        ]);

        return view(
            'teacher_evaluations.show',
            compact(
                'teacher',
                'evaluation'
            )
        );
    }
}