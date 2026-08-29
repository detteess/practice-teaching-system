<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Submission Details - TeachTrack</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 text-gray-900">

    <div class="min-h-screen">

        <!-- Navigation -->
        <nav class="bg-white border-b border-gray-200">
            <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

                <div>
                    <h1 class="text-xl font-bold text-gray-800">
                        TeachTrack
                    </h1>

                    <p class="text-sm text-gray-500">
                        Requirement Submission
                    </p>
                </div>

                <div class="flex items-center gap-4">

                    <a
                        href="{{ route('requirement-submissions.index') }}"
                        class="text-sm text-gray-600 hover:text-gray-900"
                    >
                        Back to Submissions
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button
                            type="submit"
                            class="px-4 py-2 text-sm bg-gray-800 text-white rounded-md hover:bg-gray-700"
                        >
                            Logout
                        </button>
                    </form>

                </div>

            </div>
        </nav>

        <!-- Main Content -->
        <main class="max-w-3xl mx-auto px-6 py-8">

            <div class="flex justify-between items-center mb-6">

                <div>
                    <h2 class="text-2xl font-bold">
                        Submission Details
                    </h2>

                    <p class="text-gray-600 mt-1">
                        View submitted requirement information.
                    </p>
                </div>

                @if (auth()->user()->role !== 'student_teacher')
                    <a
                        href="{{ route('requirement-submissions.edit', $requirementSubmission) }}"
                        class="px-4 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700"
                    >
                        Review
                    </a>
                @endif

            </div>

            @if (session('success'))
                <div class="mb-6 p-4 bg-green-100 text-green-800 rounded-md">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Submission Information -->
            <div class="bg-white rounded-lg shadow-sm p-6">

                <h3 class="text-lg font-semibold mb-6">
                    Submission Information
                </h3>

                <div class="space-y-6">

                    @if ($requirementSubmission->studentTeacher)

                        <div>
                            <p class="text-sm text-gray-500">
                                Student Teacher
                            </p>

                            <p class="font-medium mt-1">
                                {{ $requirementSubmission->studentTeacher->first_name }}
                                {{ $requirementSubmission->studentTeacher->middle_name }}
                                {{ $requirementSubmission->studentTeacher->last_name }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">
                                Student Number
                            </p>

                            <p class="font-medium mt-1">
                                {{ $requirementSubmission->studentTeacher->student_number }}
                            </p>
                        </div>

                    @endif

                    <div>
                        <p class="text-sm text-gray-500">
                            Requirement
                        </p>

                        <p class="font-medium mt-1">
                            {{ $requirementSubmission->requirement?->requirement_name ?? '—' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">
                            Submitted At
                        </p>

                        <p class="font-medium mt-1">
                            {{ $requirementSubmission->submitted_at
                                ? \Carbon\Carbon::parse($requirementSubmission->submitted_at)->format('F d, Y')
                                : '—' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">
                            Status
                        </p>

                        <p class="mt-1">
                            <span class="px-3 py-1 text-sm rounded-full bg-gray-200">
                                {{ ucfirst($requirementSubmission->status) }}
                            </span>
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">
                            Remarks
                        </p>

                        <p class="font-medium mt-1 whitespace-pre-line">
                            {{ $requirementSubmission->remarks ?? 'No remarks.' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">
                            Submitted File
                        </p>

                        @if ($requirementSubmission->file_path)

                            <a
                                href="{{ asset('storage/' . $requirementSubmission->file_path) }}"
                                target="_blank"
                                class="inline-block mt-2 px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50"
                            >
                                View / Download File
                            </a>

                        @else

                            <p class="font-medium mt-1">
                                No file attached.
                            </p>

                        @endif

                    </div>

                </div>

            </div>

            <!-- Actions -->
            <div class="mt-6 flex justify-between items-center">

                <a
                    href="{{ route('requirement-submissions.index') }}"
                    class="px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50"
                >
                    Back
                </a>

                @if (auth()->user()->role !== 'student_teacher')
                    <form
                        method="POST"
                        action="{{ route('requirement-submissions.destroy', $requirementSubmission) }}"
                        onsubmit="return confirm('Are you sure you want to delete this submission?');"
                    >
                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700"
                        >
                            Delete
                        </button>
                    </form>
                @endif

            </div>

        </main>

    </div>

</body>
</html>