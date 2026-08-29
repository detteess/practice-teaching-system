<?php

namespace App\Http\Controllers;

use App\Models\PartnerSchool;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PartnerSchoolController extends Controller
{
    /**
     * Display a listing of partner schools.
     */
    public function index(): View
    {
        $partnerSchools = PartnerSchool::latest()->paginate(10);

        return view('partner_schools.index', compact('partnerSchools'));
    }

    /**
     * Show the form for creating a new partner school.
     */
    public function create(): View
    {
        return view('partner_schools.create');
    }

    /**
     * Store a newly created partner school.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'school_name' => ['required', 'string', 'max:150'],
            'school_type' => ['required', 'in:public,private'],
            'address' => ['required', 'string'],
            'contact_person' => ['nullable', 'string', 'max:100'],
            'contact_number' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:100'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        PartnerSchool::create($validated);

        return redirect()
            ->route('partner-schools.index')
            ->with('success', 'Partner school added successfully.');
    }

    /**
     * Display the specified partner school.
     */
    public function show(PartnerSchool $partnerSchool): View
    {
        return view('partner_schools.show', compact('partnerSchool'));
    }

    /**
     * Show the form for editing the specified partner school.
     */
    public function edit(PartnerSchool $partnerSchool): View
    {
        return view('partner_schools.edit', compact('partnerSchool'));
    }

    /**
     * Update the specified partner school.
     */
    public function update(
        Request $request,
        PartnerSchool $partnerSchool
    ): RedirectResponse {
        $validated = $request->validate([
            'school_name' => ['required', 'string', 'max:150'],
            'school_type' => ['required', 'in:public,private'],
            'address' => ['required', 'string'],
            'contact_person' => ['nullable', 'string', 'max:100'],
            'contact_number' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:100'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        $partnerSchool->update($validated);

        return redirect()
            ->route('partner-schools.index')
            ->with('success', 'Partner school updated successfully.');
    }

    /**
     * Remove the specified partner school.
     */
    public function destroy(PartnerSchool $partnerSchool): RedirectResponse
    {
        $partnerSchool->delete();

        return redirect()
            ->route('partner-schools.index')
            ->with('success', 'Partner school deleted successfully.');
    }
}