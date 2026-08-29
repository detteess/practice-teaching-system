<?php

namespace App\Http\Controllers;

use App\Models\Evaluation;
use App\Models\StudentTeacher;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class StudentEvaluationController extends Controller
{
    /**
     * Display completed evaluations belonging to
     * the logged-in student teacher.
     */
    public function index(): View
    {
        $user = Auth::user();

        $studentTeacher = StudentTeacher::where(
            'user_id',
            $user->id
        )->firstOrFail();

        $evaluations = Evaluation::with([
            'deployment.partnerSchool',
            'deployment.teacher',
            'scores.criterion',
            'evaluator',
        ])
            ->where(
                'status',
                'completed'
            )
            ->whereHas(
                'deployment',
                function ($query) use ($studentTeacher) {
                    $query->where(
                        'student_teacher_id',
                        $studentTeacher->id
                    );
                }
            )
            ->latest('evaluation_date')
            ->paginate(10);

        return view(
            'student_evaluations.index',
            compact(
                'studentTeacher',
                'evaluations'
            )
        );
    }

    /**
     * Display one completed evaluation belonging
     * to the logged-in student teacher.
     */
    public function show(
        Evaluation $evaluation
    ): View {
        $user = Auth::user();

        $studentTeacher = StudentTeacher::where(
            'user_id',
            $user->id
        )->firstOrFail();

        $evaluation->load([
            'deployment.studentTeacher',
            'deployment.partnerSchool',
            'deployment.teacher',
            'scores.criterion',
            'evaluator',
        ]);

        /*
         * Security check:
         * The student can only view their own
         * completed evaluations.
         */
        if (
            $evaluation->status !== 'completed' ||
            !$evaluation->deployment ||
            $evaluation->deployment->student_teacher_id
                !== $studentTeacher->id
        ) {
            abort(403);
        }

        return view(
            'student_evaluations.show',
            compact(
                'studentTeacher',
                'evaluation'
            )
        );
    }
}