<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Requirement Submissions - TeachTrack</title>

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
                        Requirement Submissions
                    </p>
                </div>

                <div class="flex items-center gap-4">

                    <span class="text-sm font-medium">
                        {{ auth()->user()->name }}
                    </span>

                    @php
                        $dashboardRoute = match (auth()->user()->role) {
                            'super_admin' => 'admin.dashboard',
                            'practice_teaching_coordinator' => 'coordinator.dashboard',
                            'student_teacher' => 'student.dashboard',
                            'supervising_teacher',
                            'cooperating_teacher' => 'teacher.dashboard',
                            'campus_executive_director' => 'ced.dashboard',
                            'department_chairperson' => 'chairperson.dashboard',
                            'department_dean' => 'dean.dashboard',
                            default => null,
                        };
                    @endphp

                    @if ($dashboardRoute)
                        <a
                            href="{{ route($dashboardRoute) }}"
                            class="text-sm text-gray-600 hover:text-gray-900"
                        >
                            Dashboard
                        </a>
                    @endif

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
        <main class="max-w-7xl mx-auto px-6 py-8">

            <div class="flex justify-between items-center mb-6">

                <div>
                    <h2 class="text-2xl font-bold">
                        Requirement Submissions
                    </h2>

                    @if (auth()->user()->role === 'student_teacher')
                        <p class="text-gray-600 mt-1">
                            View and manage your submitted requirements.
                        </p>
                    @else
                        <p class="text-gray-600 mt-1">
                            Review submitted requirements from student teachers.
                        </p>
                    @endif

                </div>

                @if (auth()->user()->role === 'student_teacher')
                    <a
                        href="{{ route('requirement-submissions.create') }}"
                        class="px-4 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700"
                    >
                        Submit Requirement
                    </a>
                @endif

            </div>

            <!-- Success Message -->
            @if (session('success'))
                <div class="mb-6 p-4 bg-green-100 text-green-800 rounded-md">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Submissions Table -->
            <div class="bg-white rounded-lg shadow-sm overflow-hidden">

                <div class="overflow-x-auto">

                    <table class="w-full text-left">

                        <thead class="bg-gray-50 border-b">
                            <tr>

                                @if (auth()->user()->role !== 'student_teacher')
                                    <th class="px-6 py-4 text-sm font-semibold">
                                        Student Teacher
                                    </th>
                                @endif

                                <th class="px-6 py-4 text-sm font-semibold">
                                    Requirement
                                </th>

                                <th class="px-6 py-4 text-sm font-semibold">
                                    Submitted At
                                </th>

                                <th class="px-6 py-4 text-sm font-semibold">
                                    Status
                                </th>

                                <th class="px-6 py-4 text-sm font-semibold">
                                    Remarks
                                </th>

                                <th class="px-6 py-4 text-sm font-semibold">
                                    Actions
                                </th>

                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200">

                            @forelse ($submissions as $submission)

                                <tr class="hover:bg-gray-50">

                                    @if (auth()->user()->role !== 'student_teacher')
                                        <td class="px-6 py-4">
                                            @if ($submission->studentTeacher)
                                                {{ $submission->studentTeacher->last_name }},
                                                {{ $submission->studentTeacher->first_name }}
                                            @else
                                                —
                                            @endif
                                        </td>
                                    @endif

                                    <td class="px-6 py-4">
                                        @if ($submission->requirement)
                                            {{ $submission->requirement->requirement_name }}
                                        @else
                                            —
                                        @endif
                                    </td>

                                    <td class="px-6 py-4">
                                        {{ $submission->submitted_at
                                            ? \Carbon\Carbon::parse($submission->submitted_at)->format('F d, Y')
                                            : '—' }}
                                    </td>

                                    <td class="px-6 py-4">
                                        <span class="px-2 py-1 text-xs rounded-full bg-gray-200">
                                            {{ ucfirst($submission->status) }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4">
                                        {{ $submission->remarks ?? '—' }}
                                    </td>

                                    <td class="px-6 py-4">

                                        <div class="flex items-center gap-2">

                                            <a
                                                href="{{ route('requirement-submissions.show', $submission) }}"
                                                class="text-sm text-gray-700 hover:underline"
                                            >
                                                View
                                            </a>

                                            @if (auth()->user()->role !== 'student_teacher')
                                                <a
                                                    href="{{ route('requirement-submissions.edit', $submission) }}"
                                                    class="text-sm text-gray-700 hover:underline"
                                                >
                                                    Review
                                                </a>
                                            @endif

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td
                                        colspan="{{ auth()->user()->role === 'student_teacher' ? 6 : 6 }}"
                                        class="px-6 py-10 text-center text-gray-500"
                                    >
                                        No requirement submissions found.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                <!-- Pagination -->
                @if ($submissions->hasPages())
                    <div class="px-6 py-4 border-t">
                        {{ $submissions->links() }}
                    </div>
                @endif

            </div>

        </main>

    </div>

</body>
</html>