<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Teacher Dashboard - TeachTrack</title>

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
                    href="{{ route('teacher.dashboard') }}"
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

        <!-- Header -->
        <div class="mb-8">

            <h2 class="text-3xl font-bold">
                Welcome,
                {{ $teacher->first_name }}
                {{ $teacher->last_name }}!
            </h2>

            <p class="mt-2 text-gray-600">
                Teacher Dashboard
            </p>

        </div>


        <!-- Overview Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

            <!-- Assignments -->
            <div class="bg-white rounded-lg shadow-sm p-6">

                <p class="text-sm text-gray-500">
                    Assigned Student Teachers
                </p>

                <h3 class="text-3xl font-bold mt-2">
                    {{ $assignmentCount }}
                </h3>

                <p class="text-sm text-gray-500 mt-2">
                    Pending and active assignments
                </p>

            </div>


            <!-- Evaluation Tasks -->
            <div class="bg-white rounded-lg shadow-sm p-6">

                <p class="text-sm text-gray-500">
                    Evaluation Tasks
                </p>

                <h3 class="text-3xl font-bold mt-2">
                    {{ $evaluationTaskCount }}
                </h3>

                <p class="text-sm text-gray-500 mt-2">
                    Draft evaluations
                </p>

            </div>


            <!-- Availability -->
            <div class="bg-white rounded-lg shadow-sm p-6">

                <p class="text-sm text-gray-500">
                    Availability
                </p>

                <h3 class="text-xl font-bold mt-2">
                    {{ ucwords(
                        str_replace(
                            '_',
                            ' ',
                            $teacher->availability_status
                        )
                    ) }}
                </h3>

                <p class="text-sm text-gray-500 mt-2">
                    Current assignment availability
                </p>

            </div>

        </div>


        <!-- Teacher Information -->
        <div class="bg-white rounded-lg shadow-sm p-6 mb-8">

            <h3 class="text-xl font-semibold mb-6">
                My Information
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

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
                        Teacher Type
                    </p>

                    <p class="font-medium mt-1">

                        {{ ucwords(
                            str_replace(
                                '_',
                                ' ',
                                $teacher->teacher_type
                            )
                        ) }}

                    </p>

                </div>


                <div>

                    <p class="text-sm text-gray-500">
                        School
                    </p>

                    <p class="font-medium mt-1">
                        {{ $teacher->school_name ?? '—' }}
                    </p>

                </div>


                <div>

                    <p class="text-sm text-gray-500">
                        Total Evaluations
                    </p>

                    <p class="font-medium mt-1">
                        {{ $evaluationCount }}
                    </p>

                </div>

            </div>

        </div>


        <!-- Teacher Services -->
        <div class="bg-white rounded-lg shadow-sm p-6">

            <h3 class="text-xl font-semibold mb-6">
                Teacher Services
            </h3>


            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">


                <!-- Assignments -->
                <a
                    href="{{ route('teacher.assignments.index') }}"
                    class="border border-gray-200 rounded-lg p-5 hover:bg-gray-50 transition"
                >

                    <h4 class="font-semibold">
                        My Assignments
                    </h4>

                    <p class="text-sm text-gray-500 mt-1">
                        View student teachers assigned to you.
                    </p>

                </a>


                <!-- Availability -->
                <a
                    href="{{ route('teacher.availability.edit') }}"
                    class="border border-gray-200 rounded-lg p-5 hover:bg-gray-50 transition"
                >

                    <h4 class="font-semibold">
                        Availability
                    </h4>

                    <p class="text-sm text-gray-500 mt-1">
                        Indicate whether you are available for assignment.
                    </p>

                </a>


                <!-- Evaluations -->
                <a
                    href="{{ route('teacher.evaluations.index') }}"
                    class="border border-gray-200 rounded-lg p-5 hover:bg-gray-50 transition"
                >

                    <h4 class="font-semibold">
                        Evaluations
                    </h4>

                    <p class="text-sm text-gray-500 mt-1">
                        View evaluations associated with your assignments.
                    </p>

                    @if ($evaluationTaskCount > 0)

                        <span class="inline-flex mt-3 px-2.5 py-1 text-xs rounded-full bg-gray-200">

                            {{ $evaluationTaskCount }}
                            pending

                        </span>

                    @endif

                </a>


                <!-- History -->
                <a
                    href="{{ route('teacher.evaluations.index') }}"
                    class="border border-gray-200 rounded-lg p-5 hover:bg-gray-50 transition"
                >

                    <h4 class="font-semibold">
                        Evaluation History
                    </h4>

                    <p class="text-sm text-gray-500 mt-1">
                        View previously recorded evaluation results.
                    </p>

                </a>

            </div>

        </div>

    </main>

</div>

</body>

</html>