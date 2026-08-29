<?php

namespace App\Http\Controllers;

use App\Models\Deployment;
use App\Models\Evaluation;
use App\Models\PartnerSchool;
use App\Models\StudentTeacher;
use Illuminate\View\View;

class CEDDashboardController extends Controller
{
    /**
     * Display the Campus Executive Director dashboard.
     */
    public function index(): View
    {
        $studentTeacherCount = StudentTeacher::count();

        $partnerSchoolCount = PartnerSchool::count();

        $deploymentCount = Deployment::whereIn(
            'status',
            [
                'pending',
                'active',
            ]
        )->count();

        $evaluationCount = Evaluation::count();

        return view(
            'dashboards.ced',
            compact(
                'studentTeacherCount',
                'partnerSchoolCount',
                'deploymentCount',
                'evaluationCount'
            )
        );
    }
}