<?php

namespace App\Http\Controllers;

use App\Models\StudentTeacher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentTeacherController extends Controller
{
    /**
     * Display a listing of student teachers.
     */
    public function index(): View
    {
        $studentTeachers = StudentTeacher::latest()->paginate(10);

        return view('student_teachers.index', compact('studentTeachers'));
    }

    /**
     * Show the form for creating a new student teacher.
     */
    public function create(): View
    {
        return view('student_teachers.create');
    }

    /**
     * Store a newly created student teacher.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'student_number' => ['required', 'string', 'max:30', 'unique:student_teachers,student_number'],
            'first_name' => ['required', 'string', 'max:50'],
            'middle_name' => ['nullable', 'string', 'max:50'],
            'last_name' => ['required', 'string', 'max:50'],
            'program' => ['required', 'string', 'max:100'],
            'major' => ['nullable', 'string', 'max:100'],
            'year_level' => ['required', 'string', 'max:20'],
            'contact_number' => ['nullable', 'string', 'max:20'],
            'status' => ['required', 'in:active,inactive,completed'],
        ]);

        StudentTeacher::create($validated);

        return redirect()
            ->route('student-teachers.index')
            ->with('success', 'Student teacher added successfully.');
    }

    /**
     * Display the specified student teacher.
     */
    public function show(StudentTeacher $studentTeacher): View
    {
        return view('student_teachers.show', compact('studentTeacher'));
    }

    /**
     * Show the form for editing the specified student teacher.
     */
    public function edit(StudentTeacher $studentTeacher): View
    {
        return view('student_teachers.edit', compact('studentTeacher'));
    }

    /**
     * Update the specified student teacher.
     */
    public function update(
        Request $request,
        StudentTeacher $studentTeacher
    ): RedirectResponse {
        $validated = $request->validate([
            'student_number' => [
                'required',
                'string',
                'max:30',
                'unique:student_teachers,student_number,' . $studentTeacher->id,
            ],
            'first_name' => ['required', 'string', 'max:50'],
            'middle_name' => ['nullable', 'string', 'max:50'],
            'last_name' => ['required', 'string', 'max:50'],
            'program' => ['required', 'string', 'max:100'],
            'major' => ['nullable', 'string', 'max:100'],
            'year_level' => ['required', 'string', 'max:20'],
            'contact_number' => ['nullable', 'string', 'max:20'],
            'status' => ['required', 'in:active,inactive,completed'],
        ]);

        $studentTeacher->update($validated);

        return redirect()
            ->route('student-teachers.index')
            ->with('success', 'Student teacher updated successfully.');
    }

    /**
     * Remove the specified student teacher.
     */
    public function destroy(StudentTeacher $studentTeacher): RedirectResponse
    {
        $studentTeacher->delete();

        return redirect()
            ->route('student-teachers.index')
            ->with('success', 'Student teacher deleted successfully.');
    }
}