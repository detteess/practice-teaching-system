<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Assignment Details - TeachTrack</title>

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
                        Assignment Details
                    </p>
                </div>

                <div class="flex items-center gap-4">

                    <a
                        href="{{ route('teacher.assignments.index') }}"
                        class="text-sm text-gray-600 hover:text-gray-900"
                    >
                        My Assignments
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
        <main class="max-w-4xl mx-auto px-6 py-8">

            <div class="flex justify-between items-center mb-6">

                <div>

                    <h2 class="text-2xl font-bold">
                        Assignment Details
                    </h2>

                    <p class="text-gray-600 mt-1">
                        View the assigned student teacher and deployment information.
                    </p>

                </div>

                <a
                    href="{{ route('teacher.assignments.index') }}"
                    class="px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50"
                >
                    Back
                </a>

            </div>


            <!-- Student Teacher -->
            <div class="bg-white rounded-lg shadow-sm p-6 mb-6">

                <h3 class="text-lg font-semibold mb-6">
                    Student Teacher Information
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <div>
                        <p class="text-sm text-gray-500">
                            Full Name
                        </p>

                        <p class="font-medium mt-1">

                            {{ $deployment->studentTeacher?->first_name }}
                            {{ $deployment->studentTeacher?->middle_name }}
                            {{ $deployment->studentTeacher?->last_name }}

                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">
                            Student Number
                        </p>

                        <p class="font-medium mt-1">
                            {{ $deployment->studentTeacher?->student_number ?? '—' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">
                            Program
                        </p>

                        <p class="font-medium mt-1">
                            {{ $deployment->studentTeacher?->program ?? '—' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">
                            Major
                        </p>

                        <p class="font-medium mt-1">
                            {{ $deployment->studentTeacher?->major ?? '—' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">
                            Year Level
                        </p>

                        <p class="font-medium mt-1">
                            {{ $deployment->studentTeacher?->year_level ?? '—' }}
                        </p>
                    </div>

                </div>

            </div>


            <!-- Deployment -->
            <div class="bg-white rounded-lg shadow-sm p-6 mb-6">

                <h3 class="text-lg font-semibold mb-6">
                    Deployment Information
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <div>
                        <p class="text-sm text-gray-500">
                            Partner School
                        </p>

                        <p class="font-medium mt-1">
                            {{ $deployment->partnerSchool?->school_name ?? '—' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">
                            School Address
                        </p>

                        <p class="font-medium mt-1">
                            {{ $deployment->partnerSchool?->address ?? '—' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">
                            Deployment Date
                        </p>

                        <p class="font-medium mt-1">
                            {{ $deployment->deployment_date?->format('F d, Y') ?? '—' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">
                            End Date
                        </p>

                        <p class="font-medium mt-1">
                            {{ $deployment->end_date?->format('F d, Y') ?? '—' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">
                            Status
                        </p>

                        <p class="mt-1">
                            <span class="px-3 py-1 text-sm rounded-full bg-gray-200">
                                {{ ucfirst($deployment->status) }}
                            </span>
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">
                            Assigned Teacher
                        </p>

                        <p class="font-medium mt-1">

                            {{ $teacher->first_name }}
                            {{ $teacher->middle_name }}
                            {{ $teacher->last_name }}

                        </p>
                    </div>

                </div>

            </div>


            <!-- Remarks -->
            <div class="bg-white rounded-lg shadow-sm p-6">

                <h3 class="text-lg font-semibold mb-4">
                    Remarks
                </h3>

                <p class="text-gray-700 whitespace-pre-line">
                    {{ $deployment->remarks ?? 'No remarks available.' }}
                </p>

            </div>

        </main>

    </div>

</body>
</html>