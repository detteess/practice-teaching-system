<?php

namespace App\Http\Controllers;

use App\Models\Evaluation;
use App\Models\EvaluationCriteria;
use App\Models\EvaluationScore;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EvaluationScoreController extends Controller
{
    /**
     * Display a listing of evaluation scores.
     */
    public function index(): View
    {
        $scores = EvaluationScore::with([
            'evaluation.deployment.studentTeacher',
            'evaluation.deployment.partnerSchool',
            'evaluation.deployment.teacher',
            'criterion',
        ])
            ->latest()
            ->paginate(10);

        return view(
            'evaluation_scores.index',
            compact('scores')
        );
    }

    /**
     * Show the form for creating a new evaluation score.
     */
    public function create(
        ?Evaluation $evaluation = null
    ): View {
        $evaluations = Evaluation::with([
            'deployment.studentTeacher',
            'deployment.partnerSchool',
            'deployment.teacher',
        ])
            ->latest('evaluation_date')
            ->get();

        $criteria = EvaluationCriteria::where(
            'status',
            'active'
        )
            ->orderBy('category')
            ->orderBy('criterion_name')
            ->get();

        return view(
            'evaluation_scores.create',
            compact(
                'evaluations',
                'criteria',
                'evaluation'
            )
        );
    }

    /**
     * Store a newly created evaluation score.
     */
    public function store(
        Request $request
    ): RedirectResponse {
        $validated = $request->validate([
            'evaluation_id' => [
                'required',
                'exists:evaluations,id',
            ],

            'criterion_id' => [
                'required',
                'exists:evaluation_criteria,id',
            ],

            'score' => [
                'required',
                'numeric',
                'min:0',
            ],

            'remarks' => [
                'nullable',
                'string',
            ],
        ]);

        $criterion = EvaluationCriteria::findOrFail(
            $validated['criterion_id']
        );

        if (
            (float) $validated['score']
            > (float) $criterion->max_score
        ) {
            return back()
                ->withErrors([
                    'score' =>
                        'The score cannot exceed the maximum score of '
                        . $criterion->max_score
                        . '.',
                ])
                ->withInput();
        }

        $existingScore = EvaluationScore::where(
            'evaluation_id',
            $validated['evaluation_id']
        )
            ->where(
                'criterion_id',
                $validated['criterion_id']
            )
            ->first();

        if ($existingScore) {
            return back()
                ->withErrors([
                    'criterion_id' =>
                        'A score for this criterion has already been recorded for this evaluation.',
                ])
                ->withInput();
        }

        EvaluationScore::create($validated);

        return redirect()
            ->route('evaluations.show', $validated['evaluation_id'])
            ->with(
                'success',
                'Evaluation score added successfully.'
            );
    }

    /**
     * Display the specified evaluation score.
     */
    public function show(
        EvaluationScore $evaluationScore
    ): View {
        $evaluationScore->load([
            'evaluation.deployment.studentTeacher',
            'evaluation.deployment.partnerSchool',
            'evaluation.deployment.teacher',
            'criterion',
        ]);

        return view(
            'evaluation_scores.show',
            compact('evaluationScore')
        );
    }

    /**
     * Show the form for editing the specified evaluation score.
     */
    public function edit(
        EvaluationScore $evaluationScore
    ): View {
        $evaluationScore->load([
            'evaluation.deployment.studentTeacher',
            'evaluation.deployment.partnerSchool',
            'evaluation.deployment.teacher',
            'criterion',
        ]);

        $evaluations = Evaluation::with([
            'deployment.studentTeacher',
            'deployment.partnerSchool',
            'deployment.teacher',
        ])
            ->latest('evaluation_date')
            ->get();

        $criteria = EvaluationCriteria::where(
            'status',
            'active'
        )
            ->orderBy('category')
            ->orderBy('criterion_name')
            ->get();

        return view(
            'evaluation_scores.edit',
            compact(
                'evaluationScore',
                'evaluations',
                'criteria'
            )
        );
    }

    /**
     * Update the specified evaluation score.
     */
    public function update(
        Request $request,
        EvaluationScore $evaluationScore
    ): RedirectResponse {
        $validated = $request->validate([
            'evaluation_id' => [
                'required',
                'exists:evaluations,id',
            ],

            'criterion_id' => [
                'required',
                'exists:evaluation_criteria,id',
            ],

            'score' => [
                'required',
                'numeric',
                'min:0',
            ],

            'remarks' => [
                'nullable',
                'string',
            ],
        ]);

        $criterion = EvaluationCriteria::findOrFail(
            $validated['criterion_id']
        );

        if (
            (float) $validated['score']
            > (float) $criterion->max_score
        ) {
            return back()
                ->withErrors([
                    'score' =>
                        'The score cannot exceed the maximum score of '
                        . $criterion->max_score
                        . '.',
                ])
                ->withInput();
        }

        $duplicateScore = EvaluationScore::where(
            'evaluation_id',
            $validated['evaluation_id']
        )
            ->where(
                'criterion_id',
                $validated['criterion_id']
            )
            ->where(
                'id',
                '!=',
                $evaluationScore->id
            )
            ->first();

        if ($duplicateScore) {
            return back()
                ->withErrors([
                    'criterion_id' =>
                        'A score for this criterion has already been recorded for this evaluation.',
                ])
                ->withInput();
        }

        $evaluationScore->update($validated);

        return redirect()
            ->route(
                'evaluation-scores.show',
                $evaluationScore
            )
            ->with(
                'success',
                'Evaluation score updated successfully.'
            );
    }

    /**
     * Remove the specified evaluation score.
     */
    public function destroy(
        EvaluationScore $evaluationScore
    ): RedirectResponse {
        $evaluationScore->delete();

        return redirect()
            ->route('evaluation-scores.index')
            ->with(
                'success',
                'Evaluation score deleted successfully.'
            );
    }
}