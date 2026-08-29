<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Super Admin Dashboard - TeachTrack</title>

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
                    href="{{ route('admin.dashboard') }}"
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
                Super Admin Dashboard
            </p>

        </div>


        <!-- System Overview -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

            <!-- Users -->
            <div class="bg-white rounded-lg shadow-sm p-6">

                <p class="text-sm text-gray-500">
                    System Users
                </p>

                <h3 class="text-3xl font-bold mt-2">
                    {{ $totalUsers }}
                </h3>

                <p class="text-sm text-gray-500 mt-2">
                    Registered accounts
                </p>

            </div>


            <!-- Teachers -->
            <div class="bg-white rounded-lg shadow-sm p-6">

                <p class="text-sm text-gray-500">
                    Teachers
                </p>

                <h3 class="text-3xl font-bold mt-2">
                    {{ $totalTeachers }}
                </h3>

                <p class="text-sm text-gray-500 mt-2">
                    Supervising and cooperating teachers
                </p>

            </div>


            <!-- Student Teachers -->
            <div class="bg-white rounded-lg shadow-sm p-6">

                <p class="text-sm text-gray-500">
                    Student Teachers
                </p>

                <h3 class="text-3xl font-bold mt-2">
                    {{ $totalStudentTeachers }}
                </h3>

                <p class="text-sm text-gray-500 mt-2">
                    Registered student teachers
                </p>

            </div>


            <!-- Active Deployments -->
            <div class="bg-white rounded-lg shadow-sm p-6">

                <p class="text-sm text-gray-500">
                    Active Deployments
                </p>

                <h3 class="text-3xl font-bold mt-2">
                    {{ $activeDeployments }}
                </h3>

                <p class="text-sm text-gray-500 mt-2">
                    Current assignments
                </p>

            </div>

        </div>


        <!-- Additional System Statistics -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">

            <!-- Partner Schools -->
            <a
                href="{{ route('partner-schools.index') }}"
                class="bg-white rounded-lg shadow-sm p-6 hover:bg-gray-50 transition"
            >

                <p class="text-sm text-gray-500">
                    Partner Schools
                </p>

                <h3 class="text-3xl font-bold mt-2">
                    {{ $totalPartnerSchools }}
                </h3>

                <p class="text-sm text-gray-500 mt-2">
                    Registered schools
                </p>

            </a>


            <!-- Requirements -->
            <a
                href="{{ route('requirements.index') }}"
                class="bg-white rounded-lg shadow-sm p-6 hover:bg-gray-50 transition"
            >

                <p class="text-sm text-gray-500">
                    Requirements
                </p>

                <h3 class="text-3xl font-bold mt-2">
                    {{ $totalRequirements }}
                </h3>

                <p class="text-sm text-gray-500 mt-2">
                    Configured requirements
                </p>

            </a>


            <!-- Evaluations -->
            <a
                href="{{ route('evaluations.index') }}"
                class="bg-white rounded-lg shadow-sm p-6 hover:bg-gray-50 transition"
            >

                <p class="text-sm text-gray-500">
                    Evaluations
                </p>

                <h3 class="text-3xl font-bold mt-2">
                    {{ $totalEvaluations }}
                </h3>

                <p class="text-sm text-gray-500 mt-2">
                    Evaluation records
                </p>

            </a>

        </div>


        <!-- Operational Statistics -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

            <!-- Available Teachers -->
            <div class="bg-white rounded-lg shadow-sm p-6">

                <p class="text-sm text-gray-500">
                    Available Teachers
                </p>

                <h3 class="text-3xl font-bold mt-2">
                    {{ $availableTeachers }}
                </h3>

                <p class="text-sm text-gray-500 mt-2">
                    Currently available for assignment
                </p>

            </div>


            <!-- Pending Deployments -->
            <div class="bg-white rounded-lg shadow-sm p-6">

                <p class="text-sm text-gray-500">
                    Pending Deployments
                </p>

                <h3 class="text-3xl font-bold mt-2">
                    {{ $pendingDeployments }}
                </h3>

                <p class="text-sm text-gray-500 mt-2">
                    Waiting to become active
                </p>

            </div>


            <!-- Completed Evaluations -->
            <div class="bg-white rounded-lg shadow-sm p-6">

                <p class="text-sm text-gray-500">
                    Completed Evaluations
                </p>

                <h3 class="text-3xl font-bold mt-2">
                    {{ $completedEvaluations }}
                </h3>

                <p class="text-sm text-gray-500 mt-2">
                    Finalized evaluation records
                </p>

            </div>

        </div>


        <!-- Administration -->
        <div class="bg-white rounded-lg shadow-sm p-6">

            <h3 class="text-xl font-semibold mb-6">
                System Administration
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
                        Manage registered student teachers.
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
                        Manage registered partner schools.
                    </p>

                </a>


                <a
                    href="{{ route('requirements.index') }}"
                    class="border border-gray-200 rounded-lg p-5 hover:bg-gray-50 transition"
                >

                    <h4 class="font-semibold">
                        Requirements
                    </h4>

                    <p class="text-sm text-gray-500 mt-1">
                        Manage student teacher requirements.
                    </p>

                </a>


                <a
                    href="{{ route('requirement-submissions.index') }}"
                    class="border border-gray-200 rounded-lg p-5 hover:bg-gray-50 transition"
                >

                    <h4 class="font-semibold">
                        Requirement Submissions
                    </h4>

                    <p class="text-sm text-gray-500 mt-1">
                        Review submitted documents.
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
                        Configure evaluation criteria.
                    </p>

                </a>

            </div>

        </div>

    </main>

</div>

</body>

</html>