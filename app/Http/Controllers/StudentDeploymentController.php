<?php

namespace App\Http\Controllers;

use App\Models\Deployment;
use App\Models\StudentTeacher;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class StudentDeploymentController extends Controller
{
    /**
     * Display the logged-in student's current deployment.
     */
    public function show(): View
    {
        $user = Auth::user();

        $studentTeacher = StudentTeacher::where(
            'user_id',
            $user->id
        )->firstOrFail();

        $deployment = Deployment::with([
            'partnerSchool',
            'teacher',
        ])
            ->where(
                'student_teacher_id',
                $studentTeacher->id
            )
            ->latest('deployment_date')
            ->first();

        return view(
            'student_deployment.show',
            compact(
                'studentTeacher',
                'deployment'
            )
        );
    }
}