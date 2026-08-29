<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Deployment Details - TeachTrack</title>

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
                        Deployment Details
                    </p>
                </div>

                <div class="flex items-center gap-4">

                    <a
                        href="{{ route('deployments.index') }}"
                        class="text-sm text-gray-600 hover:text-gray-900"
                    >
                        Deployments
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
        <main class="max-w-4xl mx-auto px-6 py-8">

            @if (session('success'))
                <div class="mb-6 p-4 bg-green-100 text-green-800 rounded-md">
                    {{ session('success') }}
                </div>
            @endif


            <div class="flex justify-between items-center mb-6">

                <div>

                    <h2 class="text-2xl font-bold">
                        Deployment Details
                    </h2>

                    <p class="text-gray-600 mt-1">
                        Complete practice-teaching assignment information.
                    </p>

                </div>

                <div class="flex gap-3">

                    <a
                        href="{{ route('deployments.edit', $deployment) }}"
                        class="px-4 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700"
                    >
                        Edit
                    </a>

                    <a
                        href="{{ route('deployments.index') }}"
                        class="px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50"
                    >
                        Back
                    </a>

                </div>

            </div>


            <!-- Student Teacher -->
            <div class="bg-white rounded-lg shadow-sm p-6 mb-6">

                <h3 class="text-lg font-semibold mb-6">
                    Student Teacher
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


            <!-- Partner School -->
            <div class="bg-white rounded-lg shadow-sm p-6 mb-6">

                <h3 class="text-lg font-semibold mb-6">
                    Partner School
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <div>

                        <p class="text-sm text-gray-500">
                            School Name
                        </p>

                        <p class="font-medium mt-1">
                            {{ $deployment->partnerSchool?->school_name ?? '—' }}
                        </p>

                    </div>

                    <div>

                        <p class="text-sm text-gray-500">
                            School Type
                        </p>

                        <p class="font-medium mt-1">
                            {{ $deployment->partnerSchool?->school_type ?? '—' }}
                        </p>

                    </div>

                    <div class="md:col-span-2">

                        <p class="text-sm text-gray-500">
                            Address
                        </p>

                        <p class="font-medium mt-1">
                            {{ $deployment->partnerSchool?->address ?? '—' }}
                        </p>

                    </div>

                </div>

            </div>


            <!-- Teacher and Schedule -->
            <div class="bg-white rounded-lg shadow-sm p-6 mb-6">

                <h3 class="text-lg font-semibold mb-6">
                    Assignment Details
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <div>

                        <p class="text-sm text-gray-500">
                            Assigned Teacher
                        </p>

                        <p class="font-medium mt-1">

                            {{ $deployment->teacher?->first_name }}
                            {{ $deployment->teacher?->middle_name }}
                            {{ $deployment->teacher?->last_name }}

                        </p>

                    </div>

                    <div>

                        <p class="text-sm text-gray-500">
                            Teacher Type
                        </p>

                        <p class="font-medium mt-1">
                            {{ $deployment->teacher?->teacher_type ?? '—' }}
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