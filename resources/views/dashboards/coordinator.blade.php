<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Coordinator Dashboard - TeachTrack</title>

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
                    href="{{ route('coordinator.dashboard') }}"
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
                Welcome, {{ auth()->user()->name }}!
            </h2>

            <p class="mt-2 text-gray-600">
                Practice Teaching Coordinator Dashboard
            </p>

        </div>


        <!-- Overview -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

            <!-- Student Teachers -->
            <div class="bg-white rounded-lg shadow-sm p-6">

                <p class="text-sm text-gray-500">
                    Student Teachers
                </p>

                <h3 class="text-3xl font-bold mt-2">
                    {{ $studentTeacherCount }}
                </h3>

                <p class="text-sm text-gray-500 mt-2">
                    Active student teachers
                </p>

            </div>


            <!-- Partner Schools -->
            <div class="bg-white rounded-lg shadow-sm p-6">

                <p class="text-sm text-gray-500">
                    Partner Schools
                </p>

                <h3 class="text-3xl font-bold mt-2">
                    {{ $partnerSchoolCount }}
                </h3>

                <p class="text-sm text-gray-500 mt-2">
                    Active partner schools
                </p>

            </div>


            <!-- Deployments -->
            <div class="bg-white rounded-lg shadow-sm p-6">

                <p class="text-sm text-gray-500">
                    Current Deployments
                </p>

                <h3 class="text-3xl font-bold mt-2">
                    {{ $deploymentCount }}
                </h3>

                <p class="text-sm text-gray-500 mt-2">
                    Pending and active deployments
                </p>

            </div>


            <!-- Evaluations -->
            <div class="bg-white rounded-lg shadow-sm p-6">

                <p class="text-sm text-gray-500">
                    Evaluations
                </p>

                <h3 class="text-3xl font-bold mt-2">
                    {{ $evaluationCount }}
                </h3>

                <p class="text-sm text-gray-500 mt-2">
                    Total evaluation records
                </p>

            </div>

        </div>


        <!-- Operational Alerts -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

            <!-- Requirements -->
            <a
                href="{{ route('requirement-submissions.index') }}"
                class="bg-white rounded-lg shadow-sm p-6 hover:bg-gray-50 transition"
            >

                <p class="text-sm text-gray-500">
                    Pending Requirement Reviews
                </p>

                <h3 class="text-3xl font-bold mt-2">
                    {{ $pendingRequirementCount }}
                </h3>

                <p class="text-sm text-gray-500 mt-2">
                    Submitted requirements awaiting review
                </p>

            </a>


            <!-- Available Teachers -->
            <a
                href="{{ route('teachers.index') }}"
                class="bg-white rounded-lg shadow-sm p-6 hover:bg-gray-50 transition"
            >

                <p class="text-sm text-gray-500">
                    Available Teachers
                </p>

                <h3 class="text-3xl font-bold mt-2">
                    {{ $availableTeacherCount }}
                </h3>

                <p class="text-sm text-gray-500 mt-2">
                    Teachers currently available for assignment
                </p>

            </a>


            <!-- Unassigned Students -->
            <a
                href="{{ route('student-teachers.index') }}"
                class="bg-white rounded-lg shadow-sm p-6 hover:bg-gray-50 transition"
            >

                <p class="text-sm text-gray-500">
                    Unassigned Student Teachers
                </p>

                <h3 class="text-3xl font-bold mt-2">
                    {{ $unassignedStudentTeacherCount }}
                </h3>

                <p class="text-sm text-gray-500 mt-2">
                    Active students without a current deployment
                </p>

            </a>

        </div>


        <!-- Quick Actions -->
        <div class="bg-white rounded-lg shadow-sm p-6 mb-8">

            <h3 class="text-xl font-semibold mb-6">
                Coordinator Services
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">

                <a
                    href="{{ route('student-teachers.index') }}"
                    class="border border-gray-200 rounded-lg p-5 hover:bg-gray-50 transition"
                >

                    <h4 class="font-semibold">
                        Student Teachers
                    </h4>

                    <p class="text-sm text-gray-500 mt-1">
                        Manage student teacher records.
                    </p>

                </a>


                <a
                    href="{{ route('teachers.index') }}"
                    class="border border-gray-200 rounded-lg p-5 hover:bg-gray-50 transition"
                >

                    <h4 class="font-semibold">
                        Teachers
                    </h4>

                    <p class="text-sm text-gray-500 mt-1">
                        Manage supervising and cooperating teachers.
                    </p>

                </a>


                <a
                    href="{{ route('partner-schools.index') }}"
                    class="border border-gray-200 rounded-lg p-5 hover:bg-gray-50 transition"
                >

                    <h4 class="font-semibold">
                        Partner Schools
                    </h4>

                    <p class="text-sm text-gray-500 mt-1">
                        Manage participating schools.
                    </p>

                </a>


                <a
                    href="{{ route('deployments.index') }}"
                    class="border border-gray-200 rounded-lg p-5 hover:bg-gray-50 transition"
                >

                    <h4 class="font-semibold">
                        Deployments
                    </h4>

                    <p class="text-sm text-gray-500 mt-1">
                        Manage practice-teaching assignments.
                    </p>

                </a>


                <a
                    href="{{ route('requirement-submissions.index') }}"
                    class="border border-gray-200 rounded-lg p-5 hover:bg-gray-50 transition"
                >

                    <h4 class="font-semibold">
                        Requirements
                    </h4>

                    <p class="text-sm text-gray-500 mt-1">
                        Review submitted student requirements.
                    </p>

                </a>


                <a
                    href="{{ route('evaluations.index') }}"
                    class="border border-gray-200 rounded-lg p-5 hover:bg-gray-50 transition"
                >

                    <h4 class="font-semibold">
                        Evaluations
                    </h4>

                    <p class="text-sm text-gray-500 mt-1">
                        Manage evaluation records.
                    </p>

                </a>


                <a
                    href="{{ route('evaluation-criteria.index') }}"
                    class="border border-gray-200 rounded-lg p-5 hover:bg-gray-50 transition"
                >

                    <h4 class="font-semibold">
                        Evaluation Criteria
                    </h4>

                    <p class="text-sm text-gray-500 mt-1">
                        Manage evaluation criteria.
                    </p>

                </a>


                <a
                    href="{{ route('evaluation-scores.index') }}"
                    class="border border-gray-200 rounded-lg p-5 hover:bg-gray-50 transition"
                >

                    <h4 class="font-semibold">
                        Evaluation Scores
                    </h4>

                    <p class="text-sm text-gray-500 mt-1">
                        Manage recorded evaluation scores.
                    </p>

                </a>

            </div>

        </div>


        <!-- Recent Deployments -->
        <div class="bg-white rounded-lg shadow-sm overflow-hidden mb-8">

            <div class="px-6 py-5 border-b border-gray-200 flex justify-between items-center">

                <div>

                    <h3 class="text-lg font-semibold">
                        Recent Deployments
                    </h3>

                    <p class="text-sm text-gray-500 mt-1">
                        Most recently created or updated deployment records.
                    </p>

                </div>

                <a
                    href="{{ route('deployments.index') }}"
                    class="text-sm text-gray-700 hover:underline"
                >
                    View All
                </a>

            </div>


            <div class="overflow-x-auto">

                <table class="w-full text-left">

                    <thead class="bg-gray-50 border-b">

                        <tr>

                            <th class="px-6 py-4 text-sm font-semibold">
                                Student Teacher
                            </th>

                            <th class="px-6 py-4 text-sm font-semibold">
                                School
                            </th>

                            <th class="px-6 py-4 text-sm font-semibold">
                                Teacher
                            </th>

                            <th class="px-6 py-4 text-sm font-semibold">
                                Status
                            </th>

                        </tr>

                    </thead>


                    <tbody class="divide-y divide-gray-200">

                        @forelse ($recentDeployments as $deployment)

                            <tr class="hover:bg-gray-50">

                                <td class="px-6 py-4">

                                    {{ $deployment->studentTeacher?->last_name }},
                                    {{ $deployment->studentTeacher?->first_name }}

                                </td>


                                <td class="px-6 py-4">

                                    {{ $deployment->partnerSchool?->school_name ?? '—' }}

                                </td>


                                <td class="px-6 py-4">

                                    {{ $deployment->teacher?->last_name ?? '—' }},
                                    {{ $deployment->teacher?->first_name ?? '' }}

                                </td>


                                <td class="px-6 py-4">

                                    <span class="inline-flex px-3 py-1 text-xs rounded-full bg-gray-200">

                                        {{ ucfirst($deployment->status) }}

                                    </span>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td
                                    colspan="4"
                                    class="px-6 py-10 text-center text-gray-500"
                                >
                                    No deployment records found.
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>


        <!-- Recent Evaluations -->
        <div class="bg-white rounded-lg shadow-sm overflow-hidden">

            <div class="px-6 py-5 border-b border-gray-200 flex justify-between items-center">

                <div>

                    <h3 class="text-lg font-semibold">
                        Recent Evaluations
                    </h3>

                    <p class="text-sm text-gray-500 mt-1">
                        Latest evaluation records.
                    </p>

                </div>

                <a
                    href="{{ route('evaluations.index') }}"
                    class="text-sm text-gray-700 hover:underline"
                >
                    View All
                </a>

            </div>


            <div class="overflow-x-auto">

                <table class="w-full text-left">

                    <thead class="bg-gray-50 border-b">

                        <tr>

                            <th class="px-6 py-4 text-sm font-semibold">
                                Student Teacher
                            </th>

                            <th class="px-6 py-4 text-sm font-semibold">
                                Evaluation Type
                            </th>

                            <th class="px-6 py-4 text-sm font-semibold">
                                Date
                            </th>

                            <th class="px-6 py-4 text-sm font-semibold">
                                Status
                            </th>

                        </tr>

                    </thead>


                    <tbody class="divide-y divide-gray-200">

                        @forelse ($recentEvaluations as $evaluation)

                            <tr class="hover:bg-gray-50">

                                <td class="px-6 py-4">

                                    {{ $evaluation->deployment?->studentTeacher?->last_name }},
                                    {{ $evaluation->deployment?->studentTeacher?->first_name }}

                                </td>


                                <td class="px-6 py-4">

                                    {{ ucwords(
                                        str_replace(
                                            '_',
                                            ' ',
                                            $evaluation->evaluation_type
                                        )
                                    ) }}

                                </td>


                                <td class="px-6 py-4">

                                    {{ $evaluation->evaluation_date?->format('M d, Y') ?? '—' }}

                                </td>


                                <td class="px-6 py-4">

                                    <span class="inline-flex px-3 py-1 text-xs rounded-full bg-gray-200">

                                        {{ ucfirst($evaluation->status) }}

                                    </span>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td
                                    colspan="4"
                                    class="px-6 py-10 text-center text-gray-500"
                                >
                                    No evaluation records found.
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </main>

</div>

</body>

</html>