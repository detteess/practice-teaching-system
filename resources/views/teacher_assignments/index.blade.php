<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Assignments - TeachTrack</title>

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
                        My Teaching Assignments
                    </p>
                </div>

                <div class="flex items-center gap-4">

                    <span class="text-sm font-medium">
                        {{ auth()->user()->name }}
                    </span>

                    <a
                        href="{{ route('teacher.dashboard') }}"
                        class="text-sm text-gray-600 hover:text-gray-900"
                    >
                        Dashboard
                    </a>

                    <form
                        method="POST"
                        action="{{ route('logout') }}"
                    >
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

            <div class="mb-8">

                <h2 class="text-2xl font-bold">
                    My Assignments
                </h2>

                <p class="text-gray-600 mt-1">
                    View student teachers currently assigned to you.
                </p>

            </div>


            @if (session('success'))

                <div class="mb-6 p-4 bg-green-100 text-green-800 rounded-md">
                    {{ session('success') }}
                </div>

            @endif


            <!-- Teacher Information -->
            <div class="bg-white rounded-lg shadow-sm p-6 mb-6">

                <h3 class="text-lg font-semibold mb-5">
                    Teacher Information
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">

                    <div>
                        <p class="text-sm text-gray-500">
                            Employee Number
                        </p>

                        <p class="font-medium mt-1">
                            {{ $teacher->employee_number }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">
                            Full Name
                        </p>

                        <p class="font-medium mt-1">
                            {{ $teacher->first_name }}
                            {{ $teacher->middle_name }}
                            {{ $teacher->last_name }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">
                            Department
                        </p>

                        <p class="font-medium mt-1">
                            {{ $teacher->department }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">
                            Availability
                        </p>

                        <p class="font-medium mt-1">
                            {{ ucfirst($teacher->availability_status) }}
                        </p>
                    </div>

                </div>

            </div>


            <!-- Assignment List -->
            <div class="bg-white rounded-lg shadow-sm overflow-hidden">

                <div class="px-6 py-5 border-b border-gray-200">

                    <h3 class="text-lg font-semibold">
                        Assigned Student Teachers
                    </h3>

                </div>

                <div class="overflow-x-auto">

                    <table class="w-full text-left">

                        <thead class="bg-gray-50 border-b">

                            <tr>

                                <th class="px-6 py-4 text-sm font-semibold">
                                    Student Teacher
                                </th>

                                <th class="px-6 py-4 text-sm font-semibold">
                                    Student Number
                                </th>

                                <th class="px-6 py-4 text-sm font-semibold">
                                    Program
                                </th>

                                <th class="px-6 py-4 text-sm font-semibold">
                                    Partner School
                                </th>

                                <th class="px-6 py-4 text-sm font-semibold">
                                    Deployment Date
                                </th>

                                <th class="px-6 py-4 text-sm font-semibold">
                                    End Date
                                </th>

                                <th class="px-6 py-4 text-sm font-semibold">
                                    Status
                                </th>

                                <th class="px-6 py-4 text-sm font-semibold">
                                    Action
                                </th>

                            </tr>

                        </thead>


                        <tbody class="divide-y divide-gray-200">

                            @forelse ($assignments as $assignment)

                                <tr class="hover:bg-gray-50">

                                    <td class="px-6 py-4 font-medium">

                                        {{ $assignment->studentTeacher?->last_name }},
                                        {{ $assignment->studentTeacher?->first_name }}
                                        {{ $assignment->studentTeacher?->middle_name }}

                                    </td>

                                    <td class="px-6 py-4">
                                        {{ $assignment->studentTeacher?->student_number ?? '—' }}
                                    </td>

                                    <td class="px-6 py-4">

                                        {{ $assignment->studentTeacher?->program ?? '—' }}

                                        @if ($assignment->studentTeacher?->major)

                                            <div class="text-xs text-gray-500 mt-1">
                                                {{ $assignment->studentTeacher->major }}
                                            </div>

                                        @endif

                                    </td>

                                    <td class="px-6 py-4">
                                        {{ $assignment->partnerSchool?->school_name ?? '—' }}
                                    </td>

                                    <td class="px-6 py-4">
                                        {{ $assignment->deployment_date?->format('M d, Y') ?? '—' }}
                                    </td>

                                    <td class="px-6 py-4">
                                        {{ $assignment->end_date?->format('M d, Y') ?? '—' }}
                                    </td>

                                    <td class="px-6 py-4">

                                        <span class="px-2 py-1 text-xs rounded-full bg-gray-200">
                                            {{ ucfirst($assignment->status) }}
                                        </span>

                                    </td>

                                    <td class="px-6 py-4">

                                        <a
                                            href="{{ route('teacher.assignments.show', $assignment) }}"
                                            class="text-sm text-gray-700 hover:underline"
                                        >
                                            View
                                        </a>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td
                                        colspan="8"
                                        class="px-6 py-12 text-center text-gray-500"
                                    >
                                        You currently have no assigned student teachers.
                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>


                @if ($assignments->hasPages())

                    <div class="px-6 py-4 border-t">
                        {{ $assignments->links() }}
                    </div>

                @endif

            </div>

        </main>

    </div>

</body>
</html>