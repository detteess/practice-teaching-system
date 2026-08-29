<?php

namespace App\Http\Controllers;

use App\Models\Deployment;
use App\Models\Evaluation;
use App\Models\PartnerSchool;
use App\Models\StudentTeacher;
use Illuminate\View\View;

class DeanDashboardController extends Controller
{
    /**
     * Display the Department Dean dashboard.
     */
    public function index(): View
    {
        /*
         * Total student teachers.
         */
        $studentTeacherCount = StudentTeacher::count();

        /*
         * Total partner schools.
         */
        $partnerSchoolCount = PartnerSchool::count();

        /*
         * Current active deployments.
         */
        $activeDeploymentCount = Deployment::where(
            'status',
            'active'
        )->count();

        /*
         * Total evaluation records.
         */
        $evaluationCount = Evaluation::count();

        /*
         * Recently created/updated deployments.
         */
        $recentDeployments = Deployment::with([
            'studentTeacher',
            'partnerSchool',
            'teacher',
        ])
            ->latest('deployment_date')
            ->limit(5)
            ->get();

        /*
         * Recently recorded evaluations.
         */
        $recentEvaluations = Evaluation::with([
            'deployment.studentTeacher',
            'deployment.partnerSchool',
            'deployment.teacher',
        ])
            ->latest('evaluation_date')
            ->limit(5)
            ->get();

        return view(
            'dashboards.dean',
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