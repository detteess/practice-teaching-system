<?php

namespace App\Http\Controllers;

use App\Models\Deployment;
use App\Models\PartnerSchool;
use App\Models\StudentTeacher;
use App\Models\Teacher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DeploymentController extends Controller
{
    /**
     * Display a listing of deployments.
     */
    public function index(): View
    {
        $deployments = Deployment::with([
            'studentTeacher',
            'partnerSchool',
            'teacher',
        ])
            ->latest('deployment_date')
            ->paginate(10);

        return view(
            'deployments.index',
            compact('deployments')
        );
    }

    /**
     * Show the form for creating a new deployment.
     */
    public function create(): View
    {
        $studentTeachers = StudentTeacher::where(
            'status',
            'active'
        )
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get();

        $partnerSchools = PartnerSchool::where(
            'status',
            'active'
        )
            ->orderBy('school_name')
            ->get();

        $teachers = Teacher::where(
            'availability_status',
            'available'
        )
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get();

        return view(
            'deployments.create',
            compact(
                'studentTeachers',
                'partnerSchools',
                'teachers'
            )
        );
    }

    /**
     * Store a newly created deployment.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'student_teacher_id' => [
                'required',
                'exists:student_teachers,id',
            ],

            'partner_school_id' => [
                'required',
                'exists:partner_schools,id',
            ],

            'teacher_id' => [
                'required',
                'exists:teachers,id',
            ],

            'deployment_date' => [
                'required',
                'date',
            ],

            'end_date' => [
                'nullable',
                'date',
                'after_or_equal:deployment_date',
            ],

            'status' => [
                'required',
                'in:pending,active,completed,cancelled',
            ],

            'remarks' => [
                'nullable',
                'string',
            ],
        ]);

        // Ensure the student teacher is active.
        $studentTeacher = StudentTeacher::where(
            'id',
            $validated['student_teacher_id']
        )
            ->where('status', 'active')
            ->first();

        if (!$studentTeacher) {
            return back()
                ->withErrors([
                    'student_teacher_id' =>
                        'The selected student teacher is not active.',
                ])
                ->withInput();
        }

        // Ensure the partner school is active.
        $partnerSchool = PartnerSchool::where(
            'id',
            $validated['partner_school_id']
        )
            ->where('status', 'active')
            ->first();

        if (!$partnerSchool) {
            return back()
                ->withErrors([
                    'partner_school_id' =>
                        'The selected partner school is not active.',
                ])
                ->withInput();
        }

        // Ensure the selected teacher is available.
        $teacher = Teacher::where(
            'id',
            $validated['teacher_id']
        )
            ->where(
                'availability_status',
                'available'
            )
            ->first();

        if (!$teacher) {
            return back()
                ->withErrors([
                    'teacher_id' =>
                        'The selected teacher is not currently available.',
                ])
                ->withInput();
        }

        // Prevent overlapping active/pending deployments
        // for the same student teacher.
        $existingStudentDeployment = Deployment::where(
            'student_teacher_id',
            $validated['student_teacher_id']
        )
            ->whereIn(
                'status',
                [
                    'pending',
                    'active',
                ]
            )
            ->exists();

        if ($existingStudentDeployment) {
            return back()
                ->withErrors([
                    'student_teacher_id' =>
                        'This student teacher already has a pending or active deployment.',
                ])
                ->withInput();
        }

        // Prevent overlapping active/pending assignments
        // for the same teacher.
        $existingTeacherDeployment = Deployment::where(
            'teacher_id',
            $validated['teacher_id']
        )
            ->whereIn(
                'status',
                [
                    'pending',
                    'active',
                ]
            )
            ->exists();

        if ($existingTeacherDeployment) {
            return back()
                ->withErrors([
                    'teacher_id' =>
                        'This teacher already has a pending or active deployment.',
                ])
                ->withInput();
        }

        Deployment::create($validated);

        return redirect()
            ->route('deployments.index')
            ->with(
                'success',
                'Deployment created successfully.'
            );
    }

    /**
     * Display the specified deployment.
     */
    public function show(
        Deployment $deployment
    ): View {
        $deployment->load([
            'studentTeacher',
            'partnerSchool',
            'teacher',
            'evaluations',
        ]);

        return view(
            'deployments.show',
            compact('deployment')
        );
    }

    /**
     * Show the form for editing the specified deployment.
     */
    public function edit(
        Deployment $deployment
    ): View {
        $studentTeachers = StudentTeacher::where(
            'status',
            'active'
        )
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get();

        $partnerSchools = PartnerSchool::where(
            'status',
            'active'
        )
            ->orderBy('school_name')
            ->get();

        $teachers = Teacher::orderBy('last_name')
            ->orderBy('first_name')
            ->get();

        return view(
            'deployments.edit',
            compact(
                'deployment',
                'studentTeachers',
                'partnerSchools',
                'teachers'
            )
        );
    }

    /**
     * Update the specified deployment.
     */
    public function update(
        Request $request,
        Deployment $deployment
    ): RedirectResponse {
        $validated = $request->validate([
            'student_teacher_id' => [
                'required',
                'exists:student_teachers,id',
            ],

            'partner_school_id' => [
                'required',
                'exists:partner_schools,id',
            ],

            'teacher_id' => [
                'required',
                'exists:teachers,id',
            ],

            'deployment_date' => [
                'required',
                'date',
            ],

            'end_date' => [
                'nullable',
                'date',
                'after_or_equal:deployment_date',
            ],

            'status' => [
                'required',
                'in:pending,active,completed,cancelled',
            ],

            'remarks' => [
                'nullable',
                'string',
            ],
        ]);

        // Check student teacher status.
        $studentTeacher = StudentTeacher::where(
            'id',
            $validated['student_teacher_id']
        )
            ->where('status', 'active')
            ->first();

        if (!$studentTeacher) {
            return back()
                ->withErrors([
                    'student_teacher_id' =>
                        'The selected student teacher is not active.',
                ])
                ->withInput();
        }

        // Check partner school status.
        $partnerSchool = PartnerSchool::where(
            'id',
            $validated['partner_school_id']
        )
            ->where('status', 'active')
            ->first();

        if (!$partnerSchool) {
            return back()
                ->withErrors([
                    'partner_school_id' =>
                        'The selected partner school is not active.',
                ])
                ->withInput();
        }

        // Check teacher availability.
        $teacher = Teacher::where(
            'id',
            $validated['teacher_id']
        )
            ->where(function ($query) use ($deployment) {
                $query->where(
                    'availability_status',
                    'available'
                )
                ->orWhere(
                    'id',
                    $deployment->teacher_id
                );
            })
            ->first();

        if (!$teacher) {
            return back()
                ->withErrors([
                    'teacher_id' =>
                        'The selected teacher is not currently available.',
                ])
                ->withInput();
        }

        // Prevent another pending/active deployment
        // for the selected student teacher.
        $existingStudentDeployment = Deployment::where(
            'student_teacher_id',
            $validated['student_teacher_id']
        )
            ->whereIn(
                'status',
                [
                    'pending',
                    'active',
                ]
            )
            ->where(
                'id',
                '!=',
                $deployment->id
            )
            ->exists();

        if ($existingStudentDeployment) {
            return back()
                ->withErrors([
                    'student_teacher_id' =>
                        'This student teacher already has another pending or active deployment.',
                ])
                ->withInput();
        }

        // Prevent another pending/active deployment
        // for the selected teacher.
        $existingTeacherDeployment = Deployment::where(
            'teacher_id',
            $validated['teacher_id']
        )
            ->whereIn(
                'status',
                [
                    'pending',
                    'active',
                ]
            )
            ->where(
                'id',
                '!=',
                $deployment->id
            )
            ->exists();

        if ($existingTeacherDeployment) {
            return back()
                ->withErrors([
                    'teacher_id' =>
                        'This teacher already has another pending or active deployment.',
                ])
                ->withInput();
        }

        $deployment->update($validated);

        return redirect()
            ->route('deployments.index')
            ->with(
                'success',
                'Deployment updated successfully.'
            );
    }

    /**
     * Remove the specified deployment.
     */
    public function destroy(
        Deployment $deployment
    ): RedirectResponse {
        $deployment->delete();

        return redirect()
            ->route('deployments.index')
            ->with(
                'success',
                'Deployment deleted successfully.'
            );
    }
}