<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Student Teacher Dashboard - TeachTrack</title>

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
                    Practice Teaching Management System
                </p>

            </div>

            <div class="flex items-center gap-4">

                <a
                    href="{{ route('student.dashboard') }}"
                    class="text-sm text-gray-600 hover:text-gray-900"
                >
                    Dashboard
                </a>

                <span class="text-sm font-medium">
                    {{ auth()->user()->name }}
                </span>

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

        <!-- Welcome -->
        <div class="mb-8">

            <h2 class="text-3xl font-bold">
                Welcome,
                {{ $studentTeacher->first_name }}
                {{ $studentTeacher->last_name }}!
            </h2>

            <p class="mt-2 text-gray-600">
                Student Teacher Dashboard
            </p>

        </div>


        <!-- Status Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

            <!-- Requirements -->
            <a
                href="{{ route('requirement-submissions.index') }}"
                class="bg-white rounded-lg shadow-sm p-6 hover:bg-gray-50 transition"
            >

                <p class="text-sm text-gray-500">
                    Requirements
                </p>

                <h3 class="text-3xl font-bold mt-2">
                    {{ $submittedRequirements }}
                </h3>

                <p class="text-sm text-gray-500 mt-2">
                    Submitted requirements
                </p>

                <p class="text-sm text-gray-700 mt-4">
                    View requirements →
                </p>

            </a>


            <!-- Deployment -->
            @if ($deployment)

                <a
                    href="{{ route('student.deployment.show') }}"
                    class="bg-white rounded-lg shadow-sm p-6 hover:bg-gray-50 transition"
                >

                    <p class="text-sm text-gray-500">
                        Deployment
                    </p>

                    <h3 class="text-xl font-bold mt-2">
                        {{ ucfirst($deployment->status) }}
                    </h3>

                    <p class="text-sm text-gray-500 mt-2">
                        Current deployment
                    </p>

                    <p class="text-sm text-gray-700 mt-4">
                        {{ $deployment->partnerSchool?->school_name ?? 'School not assigned' }}
                    </p>

                </a>

            @else

                <a
                    href="{{ route('student.deployment.show') }}"
                    class="bg-white rounded-lg shadow-sm p-6 hover:bg-gray-50 transition"
                >

                    <p class="text-sm text-gray-500">
                        Deployment
                    </p>

                    <h3 class="text-xl font-bold mt-2">
                        Not Assigned
                    </h3>

                    <p class="text-sm text-gray-500 mt-2">
                        No current deployment
                    </p>

                    <p class="text-sm text-gray-700 mt-4">
                        View deployment →
                    </p>

                </a>

            @endif


            <!-- Evaluation -->
            @if ($evaluation)

                <a
                    href="{{ route('student.evaluations.show', $evaluation) }}"
                    class="bg-white rounded-lg shadow-sm p-6 hover:bg-gray-50 transition"
                >

                    <p class="text-sm text-gray-500">
                        Evaluation
                    </p>

                    <h3 class="text-xl font-bold mt-2">
                        Completed
                    </h3>

                    <p class="text-sm text-gray-500 mt-2">
                        Latest evaluation
                    </p>

                    <p class="text-sm text-gray-700 mt-4">
                        View results →
                    </p>

                </a>

            @else

                <a
                    href="{{ route('student.evaluations.index') }}"
                    class="bg-white rounded-lg shadow-sm p-6 hover:bg-gray-50 transition"
                >

                    <p class="text-sm text-gray-500">
                        Evaluation
                    </p>

                    <h3 class="text-xl font-bold mt-2">
                        No Evaluation
                    </h3>

                    <p class="text-sm text-gray-500 mt-2">
                        No completed evaluation yet
                    </p>

                    <p class="text-sm text-gray-700 mt-4">
                        View evaluations →
                    </p>

                </a>

            @endif

        </div>


        <!-- Student Information -->
        <div class="bg-white rounded-lg shadow-sm p-6 mb-8">

            <h3 class="text-xl font-semibold mb-6">
                My Information
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

                <div>

                    <p class="text-sm text-gray-500">
                        Student Number
                    </p>

                    <p class="font-medium mt-1">
                        {{ $studentTeacher->student_number }}
                    </p>

                </div>


                <div>

                    <p class="text-sm text-gray-500">
                        Full Name
                    </p>

                    <p class="font-medium mt-1">

                        {{ $studentTeacher->first_name }}
                        {{ $studentTeacher->middle_name }}
                        {{ $studentTeacher->last_name }}

                    </p>

                </div>


                <div>

                    <p class="text-sm text-gray-500">
                        Program
                    </p>

                    <p class="font-medium mt-1">
                        {{ $studentTeacher->program }}
                    </p>

                </div>


                <div>

                    <p class="text-sm text-gray-500">
                        Major
                    </p>

                    <p class="font-medium mt-1">
                        {{ $studentTeacher->major }}
                    </p>

                </div>


                <div>

                    <p class="text-sm text-gray-500">
                        Year Level
                    </p>

                    <p class="font-medium mt-1">
                        {{ $studentTeacher->year_level }}
                    </p>

                </div>


                <div>

                    <p class="text-sm text-gray-500">
                        Student Status
                    </p>

                    <p class="font-medium mt-1">
                        {{ ucfirst($studentTeacher->status) }}
                    </p>

                </div>

            </div>

        </div>


        <!-- Current Deployment -->
        @if ($deployment)

            <div class="bg-white rounded-lg shadow-sm p-6 mb-8">

                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">

                    <div>

                        <h3 class="text-xl font-semibold">
                            Current Deployment
                        </h3>

                        <p class="text-sm text-gray-500 mt-1">
                            Your current practice-teaching assignment.
                        </p>

                    </div>

                    <a
                        href="{{ route('student.deployment.show') }}"
                        class="px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50"
                    >
                        View Details
                    </a>

                </div>


                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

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
                            Assigned Teacher
                        </p>

                        <p class="font-medium mt-1">

                            {{ $deployment->teacher?->first_name }}
                            {{ $deployment->teacher?->last_name }}

                        </p>

                    </div>


                    <div>

                        <p class="text-sm text-gray-500">
                            Deployment Date
                        </p>

                        <p class="font-medium mt-1">

                            {{ $deployment->deployment_date?->format('M d, Y') ?? '—' }}

                        </p>

                    </div>


                    <div>

                        <p class="text-sm text-gray-500">
                            Status
                        </p>

                        <span class="inline-flex px-3 py-1 mt-1 text-xs rounded-full bg-gray-200">

                            {{ ucfirst($deployment->status) }}

                        </span>

                    </div>

                </div>

            </div>

        @endif


        <!-- Student Teacher Services -->
        <div class="bg-white rounded-lg shadow-sm p-6">

            <h3 class="text-xl font-semibold mb-6">
                Student Teacher Services
            </h3>


            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">


                <!-- Requirements -->
                <a
                    href="{{ route('requirement-submissions.index') }}"
                    class="border border-gray-200 rounded-lg p-5 hover:bg-gray-50 transition"
                >

                    <h4 class="font-semibold">
                        My Requirements
                    </h4>

                    <p class="text-sm text-gray-500 mt-1">
                        View and submit your required documents.
                    </p>

                </a>


                <!-- Deployment -->
                <a
                    href="{{ route('student.deployment.show') }}"
                    class="border border-gray-200 rounded-lg p-5 hover:bg-gray-50 transition"
                >

                    <h4 class="font-semibold">
                        My Deployment
                    </h4>

                    <p class="text-sm text-gray-500 mt-1">
                        View your assigned school and teacher.
                    </p>

                </a>


                <!-- Evaluations -->
                <a
                    href="{{ route('student.evaluations.index') }}"
                    class="border border-gray-200 rounded-lg p-5 hover:bg-gray-50 transition"
                >

                    <h4 class="font-semibold">
                        My Evaluations
                    </h4>

                    <p class="text-sm text-gray-500 mt-1">
                        View your completed evaluation results.
                    </p>

                </a>

            </div>

        </div>

    </main>

</div>

</body>

</html>