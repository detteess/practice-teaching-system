<?php

namespace App\Http\Controllers;

use App\Models\Deployment;
use App\Models\Evaluation;
use App\Models\PartnerSchool;
use App\Models\StudentTeacher;
use Illuminate\View\View;

class ChairpersonDashboardController extends Controller
{
    /**
     * Display the Department Chairperson dashboard.
     */
    public function index(): View
    {
        $studentTeacherCount = StudentTeacher::count();

        $partnerSchoolCount = PartnerSchool::count();

        $activeDeploymentCount = Deployment::where(
            'status',
            'active'
        )->count();

        $evaluationCount = Evaluation::count();

        $recentDeployments = Deployment::with([
            'studentTeacher',
            'partnerSchool',
            'teacher',
        ])
            ->latest('deployment_date')
            ->limit(5)
            ->get();

        $recentEvaluations = Evaluation::with([
            'deployment.studentTeacher',
            'deployment.partnerSchool',
        ])
            ->latest('evaluation_date')
            ->limit(5)
            ->get();

        return view(
            'dashboards.chairperson',
            compact(
                'studentTeacherCount',
                'partnerSchoolCount',
                'activeDeploymentCount',
                'evaluationCount',
                'recentDeployments',
                'recentEvaluations'
            )
        );
    }
}