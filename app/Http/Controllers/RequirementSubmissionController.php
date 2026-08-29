<?php

namespace App\Http\Controllers;

use App\Models\Requirement;
use App\Models\RequirementSubmission;
use App\Models\StudentTeacher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class RequirementSubmissionController extends Controller
{
    /**
     * Display requirement submissions.
     */
    public function index(): View
    {
        $user = Auth::user();

        if ($user->role === 'student_teacher') {
            $studentTeacher = StudentTeacher::where(
                'user_id',
                $user->id
            )->firstOrFail();

            $submissions = RequirementSubmission::with('requirement')
                ->where('student_teacher_id', $studentTeacher->id)
                ->latest()
                ->paginate(10);

            return view(
                'requirement_submissions.index',
                compact('submissions')
            );
        }

        if (
            !in_array(
                $user->role,
                [
                    'super_admin',
                    'practice_teaching_coordinator',
                ],
                true
            )
        ) {
            abort(403);
        }

        $submissions = RequirementSubmission::with([
            'studentTeacher',
            'requirement',
        ])
            ->latest()
            ->paginate(10);

        return view(
            'requirement_submissions.index',
            compact('submissions')
        );
    }

    /**
     * Show the submission form.
     */
    public function create(): View
    {
        $user = Auth::user();

        // Only Student Teachers and authorized administrators
        // may access the submission form.
        if (
            !in_array(
                $user->role,
                [
                    'student_teacher',
                    'super_admin',
                    'practice_teaching_coordinator',
                ],
                true
            )
        ) {
            abort(403);
        }

        $requirements = Requirement::where('status', 'active')
            ->orderBy('requirement_name')
            ->get();

        $studentTeachers = collect();

        if ($user->role !== 'student_teacher') {
            $studentTeachers = StudentTeacher::orderBy('last_name')
                ->orderBy('first_name')
                ->get();
        }

        return view(
            'requirement_submissions.create',
            compact(
                'requirements',
                'studentTeachers'
            )
        );
    }

    /**
     * Store a new requirement submission.
     */
    public function store(Request $request): RedirectResponse
    {
        $user = Auth::user();

        if (
            !in_array(
                $user->role,
                [
                    'student_teacher',
                    'super_admin',
                    'practice_teaching_coordinator',
                ],
                true
            )
        ) {
            abort(403);
        }

        $rules = [
            'requirement_id' => [
                'required',
                'exists:requirements,id',
            ],
            'file' => [
                'required',
                'file',
                'mimes:pdf,doc,docx,jpg,jpeg,png',
                'max:10240',
            ],
        ];

        if ($user->role !== 'student_teacher') {
            $rules['student_teacher_id'] = [
                'required',
                'exists:student_teachers,id',
            ];
        }

        $validated = $request->validate($rules);

        if ($user->role === 'student_teacher') {
            $studentTeacher = StudentTeacher::where(
                'user_id',
                $user->id
            )->firstOrFail();

            $studentTeacherId = $studentTeacher->id;
        } else {
            $studentTeacherId = $validated['student_teacher_id'];
        }

        $requirement = Requirement::where('id', $validated['requirement_id'])
            ->where('status', 'active')
            ->firstOrFail();

        $existingSubmission = RequirementSubmission::where(
            'student_teacher_id',
            $studentTeacherId
        )
            ->where(
                'requirement_id',
                $requirement->id
            )
            ->first();

        if ($existingSubmission) {
            return back()
                ->withErrors([
                    'requirement_id' =>
                        'A submission for this requirement already exists for the selected student teacher.',
                ])
                ->withInput();
        }

        $filePath = $request
            ->file('file')
            ->store(
                'requirement-submissions',
                'public'
            );

        RequirementSubmission::create([
            'student_teacher_id' => $studentTeacherId,
            'requirement_id' => $requirement->id,
            'file_path' => $filePath,
            'submitted_at' => now()->toDateString(),
            'status' => 'submitted',
            'remarks' => null,
        ]);

        return redirect()
            ->route('requirement-submissions.index')
            ->with(
                'success',
                'Requirement submitted successfully.'
            );
    }

    /**
     * Display a requirement submission.
     */
    public function show(
        RequirementSubmission $requirementSubmission
    ): View {
        $user = Auth::user();

        $requirementSubmission->load([
            'studentTeacher',
            'requirement',
        ]);

        if ($user->role === 'student_teacher') {
            $studentTeacher = StudentTeacher::where(
                'user_id',
                $user->id
            )->firstOrFail();

            if (
                $requirementSubmission->student_teacher_id
                !== $studentTeacher->id
            ) {
                abort(403);
            }
        } elseif (
            !in_array(
                $user->role,
                [
                    'super_admin',
                    'practice_teaching_coordinator',
                ],
                true
            )
        ) {
            abort(403);
        }

        return view(
            'requirement_submissions.show',
            compact('requirementSubmission')
        );
    }

    /**
     * Show the review form.
     */
    public function edit(
        RequirementSubmission $requirementSubmission
    ): View {
        $user = Auth::user();

        if (
            !in_array(
                $user->role,
                [
                    'super_admin',
                    'practice_teaching_coordinator',
                ],
                true
            )
        ) {
            abort(403);
        }

        $requirementSubmission->load([
            'studentTeacher',
            'requirement',
        ]);

        return view(
            'requirement_submissions.edit',
            compact('requirementSubmission')
        );
    }

    /**
     * Update the submission status and remarks.
     */
    public function update(
        Request $request,
        RequirementSubmission $requirementSubmission
    ): RedirectResponse {
        $user = Auth::user();

        if (
            !in_array(
                $user->role,
                [
                    'super_admin',
                    'practice_teaching_coordinator',
                ],
                true
            )
        ) {
            abort(403);
        }

        $validated = $request->validate([
            'status' => [
                'required',
                'in:pending,submitted,approved,rejected',
            ],
            'remarks' => [
                'nullable',
                'string',
            ],
        ]);

        $requirementSubmission->update($validated);

        return redirect()
            ->route(
                'requirement-submissions.show',
                $requirementSubmission
            )
            ->with(
                'success',
                'Requirement submission updated successfully.'
            );
    }

    /**
     * Delete a requirement submission.
     */
    public function destroy(
        RequirementSubmission $requirementSubmission
    ): RedirectResponse {
        $user = Auth::user();

        if (
            !in_array(
                $user->role,
                [
                    'super_admin',
                    'practice_teaching_coordinator',
                ],
                true
            )
        ) {
            abort(403);
        }

        if (
            $requirementSubmission->file_path &&
            Storage::disk('public')->exists(
                $requirementSubmission->file_path
            )
        ) {
            Storage::disk('public')->delete(
                $requirementSubmission->file_path
            );
        }

        $requirementSubmission->delete();

        return redirect()
            ->route('requirement-submissions.index')
            ->with(
                'success',
                'Requirement submission deleted successfully.'
            );
    }
}