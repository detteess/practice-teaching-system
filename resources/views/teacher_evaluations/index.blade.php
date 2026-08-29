<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>My Evaluations - TeachTrack</title>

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
                    Teacher Evaluation Records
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

            <h2 class="text-2xl font-bold">
                My Evaluations
            </h2>

            <p class="text-gray-600 mt-1">
                View evaluation records associated with your assigned student teachers.
            </p>

        </div>


        <!-- Teacher Information -->
        <div class="bg-white rounded-lg shadow-sm p-6 mb-6">

            <h3 class="text-lg font-semibold mb-5">
                Teacher Information
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">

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
                        Availability
                    </p>

                    <p class="font-medium mt-1">

                        {{ ucwords(
                            str_replace(
                                '_',
                                ' ',
                                $teacher->availability_status
                            )
                        ) }}

                    </p>

                </div>

            </div>

        </div>


        <!-- Evaluation Records -->
        <div class="bg-white rounded-lg shadow-sm overflow-hidden">

            <div class="px-6 py-5 border-b border-gray-200">

                <h3 class="text-lg font-semibold">
                    Evaluation Records
                </h3>

                <p class="text-sm text-gray-500 mt-1">
                    Evaluations associated with your practice-teaching assignments.
                </p>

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

                            <th class="px-6 py-4 text-sm font-semibold">
                                Scores
                            </th>

                            <th class="px-6 py-4 text-sm font-semibold">
                                Action
                            </th>

                        </tr>

                    </thead>


                    <tbody class="divide-y divide-gray-200">

                        @forelse ($evaluations as $evaluation)

                            <tr class="hover:bg-gray-50">

                                <!-- Student Teacher -->
                                <td class="px-6 py-4">

                                    @if ($evaluation->deployment?->studentTeacher)

                                        <div class="font-medium">

                                            {{ $evaluation->deployment->studentTeacher->last_name }},
                                            {{ $evaluation->deployment->studentTeacher->first_name }}

                                        </div>

                                        <div class="text-xs text-gray-500 mt-1">

                                            {{ $evaluation->deployment->studentTeacher->student_number ?? '—' }}

                                        </div>

                                    @else

                                        —

                                    @endif

                                </td>


                                <!-- Evaluation Type -->
                                <td class="px-6 py-4">

                                    {{ ucwords(
                                        str_replace(
                                            '_',
                                            ' ',
                                            $evaluation->evaluation_type
                                        )
                                    ) }}

                                </td>


                                <!-- Date -->
                                <td class="px-6 py-4">

                                    {{ $evaluation->evaluation_date?->format('M d, Y') ?? '—' }}

                                </td>


                                <!-- Status -->
                                <td class="px-6 py-4">

                                    <span class="inline-flex px-3 py-1 text-xs rounded-full bg-gray-200">

                                        {{ ucfirst($evaluation->status) }}

                                    </span>

                                </td>


                                <!-- Scores -->
                                <td class="px-6 py-4">

                                    {{ $evaluation->scores->count() }}

                                </td>


                                <!-- Action -->
                                <td class="px-6 py-4">

                                    <a
                                        href="{{ route('teacher.evaluations.show', $evaluation) }}"
                                        class="text-sm text-gray-700 hover:underline"
                                    >
                                        View Evaluation
                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td
                                    colspan="6"
                                    class="px-6 py-12 text-center text-gray-500"
                                >
                                    No evaluation records are available for your assignments yet.
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            @if ($evaluations->hasPages())

                <div class="px-6 py-4 border-t">

                    {{ $evaluations->links() }}

                </div>

            @endif

        </div>

    </main>

</div>

</body>

</html>