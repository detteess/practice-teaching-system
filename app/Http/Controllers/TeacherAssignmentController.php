<?php

namespace App\Http\Controllers;

use App\Models\Deployment;
use App\Models\Teacher;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TeacherAssignmentController extends Controller
{
    /**
     * Display assignments belonging to the logged-in teacher.
     */
    public function index(): View
    {
        $user = Auth::user();

        $teacher = Teacher::where(
            'user_id',
            $user->id
        )->firstOrFail();

        $assignments = Deployment::with([
            'studentTeacher',
            'partnerSchool',
        ])
            ->where('teacher_id', $teacher->id)
            ->latest('deployment_date')
            ->paginate(10);

        return view(
            'teacher_assignments.index',
            compact(
                'teacher',
                'assignments'
            )
        );
    }

    /**
     * Display a specific assignment.
     */
    public function show(
        Deployment $deployment
    ): View {
        $user = Auth::user();

        $teacher = Teacher::where(
            'user_id',
            $user->id
        )->firstOrFail();

        // A teacher can only view their own assignments.
        if ($deployment->teacher_id !== $teacher->id) {
            abort(403);
        }

        $deployment->load([
            'studentTeacher',
            'partnerSchool',
            'teacher',
        ]);

        return view(
            'teacher_assignments.show',
            compact(
                'teacher',
                'deployment'
            )
        );
    }
}