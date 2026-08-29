<?php

namespace App\Http\Controllers;

use App\Models\Deployment;
use App\Models\Evaluation;
use App\Models\Teacher;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TeacherDashboardController extends Controller
{
    /**
     * Display the teacher dashboard.
     */
    public function index(): View
    {
        $user = Auth::user();

        $teacher = Teacher::where(
            'user_id',
            $user->id
        )->firstOrFail();

        $assignmentCount = Deployment::where(
            'teacher_id',
            $teacher->id
        )
            ->whereIn(
                'status',
                [
                    'pending',
                    'active',
                ]
            )
            ->count();

        $evaluationTaskCount = Evaluation::whereHas(
            'deployment',
            function ($query) use ($teacher) {
                $query->where(
                    'teacher_id',
                    $teacher->id
                );
            }
        )
            ->where(
                'status',
                'draft'
            )
            ->count();

        $evaluationCount = Evaluation::whereHas(
            'deployment',
            function ($query) use ($teacher) {
                $query->where(
                    'teacher_id',
                    $teacher->id
                );
            }
        )->count();

        return view(
            'dashboards.teacher',
            compact(
                'teacher',
                'assignmentCount',
                'evaluationTaskCount',
                'evaluationCount'
            )
        );
    }
}