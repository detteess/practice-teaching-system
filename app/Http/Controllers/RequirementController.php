<?php

namespace App\Http\Controllers;

use App\Models\Requirement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RequirementController extends Controller
{
    /**
     * Display a listing of requirements.
     */
    public function index(): View
    {
        $requirements = Requirement::latest()->paginate(10);

        return view('requirements.index', compact('requirements'));
    }

    /**
     * Show the form for creating a new requirement.
     */
    public function create(): View
    {
        return view('requirements.create');
    }

    /**
     * Store a newly created requirement.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'requirement_name' => [
                'required',
                'string',
                'max:150',
            ],
            'description' => [
                'nullable',
                'string',
            ],
            'status' => [
                'required',
                'in:active,inactive',
            ],
        ]);

        Requirement::create($validated);

        return redirect()
            ->route('requirements.index')
            ->with('success', 'Requirement added successfully.');
    }

    /**
     * Display the specified requirement.
     */
    public function show(Requirement $requirement): View
    {
        return view('requirements.show', compact('requirement'));
    }

    /**
     * Show the form for editing the specified requirement.
     */
    public function edit(Requirement $requirement): View
    {
        return view('requirements.edit', compact('requirement'));
    }

    /**
     * Update the specified requirement.
     */
    public function update(
        Request $request,
        Requirement $requirement
    ): RedirectResponse {
        $validated = $request->validate([
            'requirement_name' => [
                'required',
                'string',
                'max:150',
            ],
            'description' => [
                'nullable',
                'string',
            ],
            'status' => [
                'required',
                'in:active,inactive',
            ],
        ]);

        $requirement->update($validated);

        return redirect()
            ->route('requirements.index')
            ->with('success', 'Requirement updated successfully.');
    }

    /**
     * Remove the specified requirement.
     */
    public function destroy(Requirement $requirement): RedirectResponse
    {
        $requirement->delete();

        return redirect()
            ->route('requirements.index')
            ->with('success', 'Requirement deleted successfully.');
    }
}