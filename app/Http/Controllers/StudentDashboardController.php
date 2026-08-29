<?php

namespace App\Http\Controllers;

use App\Models\Evaluation;
use App\Models\RequirementSubmission;
use App\Models\StudentTeacher;
use App\Models\Deployment;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class StudentDashboardController extends Controller
{
    /**
     * Display the student teacher dashboard.
     */
    public function index(): View
    {
        $user = Auth::user();

        $studentTeacher = StudentTeacher::where(
            'user_id',
            $user->id
        )->firstOrFail();

        /*
         * Count submitted requirements.
         */
        $submittedRequirements = RequirementSubmission::where(
            'student_teacher_id',
            $studentTeacher->id
        )
            ->whereIn(
                'status',
                [
                    'submitted',
                    'approved',
                ]
            )
            ->count();

        /*
         * Get the most recent active or pending deployment.
         */
        $deployment = Deployment::with([
            'partnerSchool',
            'teacher',
        ])
            ->where(
                'student_teacher_id',
                $studentTeacher->id
            )
            ->whereIn(
                'status',
                [
                    'pending',
                    'active',
                ]
            )
            ->latest('deployment_date')
            ->first();

        /*
         * Get the most recent completed evaluation.
         */
        $evaluation = Evaluation::with([
            'scores.criterion',
            'evaluator',
            'deployment',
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
            ->first();

        return view(
            'dashboards.student',
            compact(
                'studentTeacher',
                'submittedRequirements',
                'deployment',
                'evaluation'
            )
        );
    }
}