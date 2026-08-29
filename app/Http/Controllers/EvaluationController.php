<?php

namespace App\Http\Controllers;

use App\Models\Deployment;
use App\Models\Evaluation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EvaluationController extends Controller
{
    /**
     * Display a listing of evaluations.
     */
    public function index(): View
    {
        $evaluations = Evaluation::with([
            'deployment.studentTeacher',
            'deployment.partnerSchool',
            'deployment.teacher',
            'evaluator',
        ])
            ->latest('evaluation_date')
            ->paginate(10);

        return view(
            'evaluations.index',
            compact('evaluations')
        );
    }

    /**
     * Show the form for creating a new evaluation.
     */
    public function create(): View
    {
        $deployments = Deployment::with([
            'studentTeacher',
            'partnerSchool',
            'teacher',
        ])
            ->whereIn('status', [
                'pending',
                'active',
            ])
            ->latest('deployment_date')
            ->get();

        return view(
            'evaluations.create',
            compact('deployments')
        );
    }

    /**
     * Store a newly created evaluation.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'deployment_id' => [
                'required',
                'exists:deployments,id',
            ],

            'evaluation_type' => [
                'required',
                'in:supervising_teacher,cooperating_teacher',
            ],

            'evaluation_date' => [
                'required',
                'date',
            ],

            'overall_remarks' => [
                'nullable',
                'string',
            ],

            'status' => [
                'required',
                'in:draft,completed',
            ],
        ]);

        $deployment = Deployment::findOrFail(
            $validated['deployment_id']
        );

        if (
            !in_array(
                $deployment->status,
                [
                    'pending',
                    'active',
                ],
                true
            )
        ) {
            return back()
                ->withErrors([
                    'deployment_id' =>
                        'Evaluations can only be created for pending or active deployments.',
                ])
                ->withInput();
        }

        // Make sure the evaluation type matches the assigned teacher.
        $teacherType = $deployment->teacher?->teacher_type;

        if (
            $teacherType !== $validated['evaluation_type']
        ) {
            return back()
                ->withErrors([
                    'evaluation_type' =>
                        'The evaluation type must match the assigned teacher type.',
                ])
                ->withInput();
        }

        // Prevent duplicate evaluation types for the same deployment.
        $existingEvaluation = Evaluation::where(
            'deployment_id',
            $deployment->id
        )
            ->where(
                'evaluation_type',
                $validated['evaluation_type']
            )
            ->exists();

        if ($existingEvaluation) {
            return back()
                ->withErrors([
                    'evaluation_type' =>
                        'An evaluation of this type already exists for this deployment.',
                ])
                ->withInput();
        }

        $validated['evaluator_id'] = auth()->id();

        Evaluation::create($validated);

        return redirect()
            ->route('evaluations.index')
            ->with(
                'success',
                'Evaluation created successfully.'
            );
    }

    /**
     * Display the specified evaluation.
     */
    public function show(
        Evaluation $evaluation
    ): View {
        $evaluation->load([
            'deployment.studentTeacher',
            'deployment.partnerSchool',
            'deployment.teacher',
            'scores.criterion',
            'evaluator',
        ]);

        $totalScore = $evaluation->scores->sum(
            fn ($score) => (float) $score->score
        );

        $criteriaScored = $evaluation->scores->count();

        return view(
            'evaluations.show',
            compact(
                'evaluation',
                'totalScore',
                'criteriaScored'
            )
        );
    }

    /**
     * Show the form for editing the specified evaluation.
     */
    public function edit(
        Evaluation $evaluation
    ): View {
        $evaluation->load([
            'deployment.studentTeacher',
            'deployment.partnerSchool',
            'deployment.teacher',
        ]);

        $deployments = Deployment::with([
            'studentTeacher',
            'partnerSchool',
            'teacher',
        ])
            ->whereIn(
                'status',
                [
                    'pending',
                    'active',
                    'completed',
                ]
            )
            ->latest('deployment_date')
            ->get();

        return view(
            'evaluations.edit',
            compact(
                'evaluation',
                'deployments'
            )
        );
    }

    /**
     * Update the specified evaluation.
     */
    public function update(
        Request $request,
        Evaluation $evaluation
    ): RedirectResponse {
        $validated = $request->validate([
            'deployment_id' => [
                'required',
                'exists:deployments,id',
            ],

            'evaluation_type' => [
                'required',
                'in:supervising_teacher,cooperating_teacher',
            ],

            'evaluation_date' => [
                'required',
                'date',
            ],

            'overall_remarks' => [
                'nullable',
                'string',
            ],

            'status' => [
                'required',
                'in:draft,completed',
            ],
        ]);

        $deployment = Deployment::findOrFail(
            $validated['deployment_id']
        );

        $teacherType = $deployment->teacher?->teacher_type;

        if (
            $teacherType !== $validated['evaluation_type']
        ) {
            return back()
                ->withErrors([
                    'evaluation_type' =>
                        'The evaluation type must match the assigned teacher type.',
                ])
                ->withInput();
        }

        $duplicate = Evaluation::where(
            'deployment_id',
            $validated['deployment_id']
        )
            ->where(
                'evaluation_type',
                $validated['evaluation_type']
            )
            ->where(
                'id',
                '!=',
                $evaluation->id
            )
            ->exists();

        if ($duplicate) {
            return back()
                ->withErrors([
                    'evaluation_type' =>
                        'An evaluation of this type already exists for this deployment.',
                ])
                ->withInput();
        }

        $evaluation->update($validated);

        return redirect()
            ->route(
                'evaluations.show',
                $evaluation
            )
            ->with(
                'success',
                'Evaluation updated successfully.'
            );
    }

    /**
     * Remove the specified evaluation.
     */
    public function destroy(
        Evaluation $evaluation
    ): RedirectResponse {
        $evaluation->delete();

        return redirect()
            ->route('evaluations.index')
            ->with(
                'success',
                'Evaluation deleted successfully.'
            );
    }
}