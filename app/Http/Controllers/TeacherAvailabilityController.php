<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TeacherAvailabilityController extends Controller
{
    /**
     * Display the logged-in teacher's availability.
     */
    public function edit(): View
    {
        $user = Auth::user();

        $teacher = Teacher::where(
            'user_id',
            $user->id
        )->firstOrFail();

        return view(
            'teacher_availability.edit',
            compact('teacher')
        );
    }

    /**
     * Update the logged-in teacher's availability.
     */
    public function update(): RedirectResponse
    {
        $user = Auth::user();

        $teacher = Teacher::where(
            'user_id',
            $user->id
        )->firstOrFail();

        $validated = request()->validate([
            'availability_status' => [
                'required',
                'in:available,unavailable',
            ],
        ]);

        $teacher->update($validated);

        return redirect()
            ->route('teacher.availability.edit')
            ->with(
                'success',
                'Availability status updated successfully.'
            );
    }
}