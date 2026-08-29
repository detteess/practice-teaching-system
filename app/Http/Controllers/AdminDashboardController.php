<?php

namespace App\Http\Controllers;

use App\Models\Deployment;
use App\Models\Evaluation;
use App\Models\PartnerSchool;
use App\Models\Requirement;
use App\Models\StudentTeacher;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    /**
     * Display the Super Admin dashboard.
     */
    public function index(): View
    {
        /*
         * Total registered system users.
         */
        $totalUsers = User::count();

        /*
         * Total registered teachers.
         */
        $totalTeachers = Teacher::count();

        /*
         * Total registered student teachers.
         */
        $totalStudentTeachers = StudentTeacher::count();

        /*
         * Total active deployments.
         */
        $activeDeployments = Deployment::where(
            'status',
            'active'
        )->count();

        /*
         * Total registered partner schools.
         */
        $totalPartnerSchools = PartnerSchool::count();

        /*
         * Total requirements configured in the system.
         */
        $totalRequirements = Requirement::count();

        /*
         * Total evaluation records.
         */
        $totalEvaluations = Evaluation::count();

        /*
         * Teachers currently available for deployment.
         */
        $availableTeachers = Teacher::where(
            'availability_status',
            'available'
        )->count();

        /*
         * Pending deployments.
         */
        $pendingDeployments = Deployment::where(
            'status',
            'pending'
        )->count();

        /*
         * Completed evaluations.
         */
        $completedEvaluations = Evaluation::where(
            'status',
            'completed'
        )->count();

        return view(
            'dashboards.admin',
            compact(
                'totalUsers',
                'totalTeachers',
                'totalStudentTeachers',
                'activeDeployments',
                'totalPartnerSchools',
                'totalRequirements',
                'totalEvaluations',
                'availableTeachers',
                'pendingDeployments',
                'completedEvaluations'
            )
        );
    }
}