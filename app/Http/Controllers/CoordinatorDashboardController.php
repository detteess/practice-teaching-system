<?php

namespace App\Http\Controllers;

use App\Models\Deployment;
use App\Models\Evaluation;
use App\Models\PartnerSchool;
use App\Models\RequirementSubmission;
use App\Models\StudentTeacher;
use App\Models\Teacher;
use Illuminate\View\View;

class CoordinatorDashboardController extends Controller
{
    /**
     * Display the practice teaching coordinator dashboard.
     */
    public function index(): View
    {
        /*
         * Total active student teachers.
         */
        $studentTeacherCount = StudentTeacher::where(
            'status',
            'active'
        )->count();

        /*
         * Total active partner schools.
         */
        $partnerSchoolCount = PartnerSchool::where(
            'status',
            'active'
        )->count();

        /*
         * Current pending and active deployments.
         */
        $deploymentCount = Deployment::whereIn(
            'status',
            [
                'pending',
                'active',
            ]
        )->count();

        /*
         * Total evaluation records.
         */
        $evaluationCount = Evaluation::count();

        /*
         * Requirements currently waiting for review.
         */
        $pendingRequirementCount = RequirementSubmission::where(
            'status',
            'submitted'
        )->count();

        /*
         * Available teachers.
         */
        $availableTeacherCount = Teacher::where(
            'availability_status',
            'available'
        )->count();

        /*
         * Active student teachers without an active/pending deployment.
         */
        $unassignedStudentTeacherCount = StudentTeacher::where(
            'status',
            'active'
        )
            ->whereDoesntHave(
                'deployments',
                function ($query) {
                    $query->whereIn(
                        'status',
                        [
                            'pending',
                            'active',
                        ]
                    );
                }
            )
            ->count();

        /*
         * Recent deployments.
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
         * Recent evaluations.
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
            'dashboards.coordinator',
            compact(
                'studentTeacherCount',
                'partnerSchoolCount',
                'deploymentCount',
                'evaluationCount',
                'pendingRequirementCount',
                'availableTeacherCount',
                'unassignedStudentTeacherCount',
                'recentDeployments',
                'recentEvaluations'
            )
        );
    }
}