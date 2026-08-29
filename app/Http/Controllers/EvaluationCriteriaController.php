<?php

namespace App\Http\Controllers;

use App\Models\EvaluationCriteria;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EvaluationCriteriaController extends Controller
{
    /**
     * Display a listing of evaluation criteria.
     */
    public function index(): View
    {
        $criteria = EvaluationCriteria::latest()
            ->paginate(10);

        return view(
            'evaluation_criteria.index',
            compact('criteria')
        );
    }

    /**
     * Show the form for creating a new evaluation criterion.
     */
    public function create(): View
    {
        return view('evaluation_criteria.create');
    }

    /**
     * Store a newly created evaluation criterion.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'criterion_name' => [
                'required',
                'string',
                'max:150',
                'unique:evaluation_criteria,criterion_name',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'category' => [
                'required',
                'string',
                'max:100',
            ],

            'max_score' => [
                'required',
                'numeric',
                'min:1',
            ],

            'status' => [
                'required',
                'in:active,inactive',
            ],
        ]);

        EvaluationCriteria::create($validated);

        return redirect()
            ->route('evaluation-criteria.index')
            ->with(
                'success',
                'Evaluation criterion added successfully.'
            );
    }

    /**
     * Display the specified evaluation criterion.
     */
    public function show(
        EvaluationCriteria $evaluationCriterion
    ): View {
        $evaluationCriterion->load('scores');

        return view(
            'evaluation_criteria.show',
            compact('evaluationCriterion')
        );
    }

    /**
     * Show the form for editing the specified evaluation criterion.
     */
    public function edit(
        EvaluationCriteria $evaluationCriterion
    ): View {
        return view(
            'evaluation_criteria.edit',
            compact('evaluationCriterion')
        );
    }

    /**
     * Update the specified evaluation criterion.
     */
    public function update(
        Request $request,
        EvaluationCriteria $evaluationCriterion
    ): RedirectResponse {
        $validated = $request->validate([
            'criterion_name' => [
                'required',
                'string',
                'max:150',
                'unique:evaluation_criteria,criterion_name,' .
                    $evaluationCriterion->id,
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'category' => [
                'required',
                'string',
                'max:100',
            ],

            'max_score' => [
                'required',
                'numeric',
                'min:1',
            ],

            'status' => [
                'required',
                'in:active,inactive',
            ],
        ]);

        $evaluationCriterion->update($validated);

        return redirect()
            ->route(
                'evaluation-criteria.show',
                $evaluationCriterion
            )
            ->with(
                'success',
                'Evaluation criterion updated successfully.'
            );
    }

    /**
     * Remove the specified evaluation criterion.
     */
    public function destroy(
        EvaluationCriteria $evaluationCriterion
    ): RedirectResponse {
        $evaluationCriterion->delete();

        return redirect()
            ->route('evaluation-criteria.index')
            ->with(
                'success',
                'Evaluation criterion deleted successfully.'
            );
    }
}