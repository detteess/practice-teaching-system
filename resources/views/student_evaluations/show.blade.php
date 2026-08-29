<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>My Evaluation Results - TeachTrack</title>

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
                    My Evaluation Results
                </p>

            </div>

            <div class="flex items-center gap-4">

                <a
                    href="{{ route('student.evaluations.index') }}"
                    class="text-sm text-gray-600 hover:text-gray-900"
                >
                    My Evaluations
                </a>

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
    <main class="max-w-5xl mx-auto px-6 py-8">

        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">

            <div>

                <h2 class="text-2xl font-bold">
                    Evaluation Results
                </h2>

                <p class="text-gray-600 mt-1">
                    Your finalized practice-teaching evaluation result.
                </p>

            </div>

            <a
                href="{{ route('student.evaluations.index') }}"
                class="px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50"
            >
                Back to Evaluations
            </a>

        </div>


        <!-- Evaluation Summary -->
        @php
            $totalScore = $evaluation->scores->sum(
                fn ($score) => (float) $score->score
            );

            $totalMaxScore = $evaluation->scores->sum(
                fn ($score) => $score->criterion
                    ? (float) $score->criterion->max_score
                    : 0
            );

            $percentage = $totalMaxScore > 0
                ? ($totalScore / $totalMaxScore) * 100
                : 0;
        @endphp


        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">

            <div class="bg-white rounded-lg shadow-sm p-6">

                <p class="text-sm text-gray-500">
                    Total Score
                </p>

                <h3 class="text-3xl font-bold mt-2">
                    {{ number_format($totalScore, 2) }}
                </h3>

            </div>


            <div class="bg-white rounded-lg shadow-sm p-6">

                <p class="text-sm text-gray-500">
                    Maximum Score
                </p>

                <h3 class="text-3xl font-bold mt-2">
                    {{ number_format($totalMaxScore, 2) }}
                </h3>

            </div>


            <div class="bg-white rounded-lg shadow-sm p-6">

                <p class="text-sm text-gray-500">
                    Percentage
                </p>

                <h3 class="text-3xl font-bold mt-2">
                    {{ number_format($percentage, 2) }}%
                </h3>

            </div>

        </div>


        <!-- Student Information -->
        <div class="bg-white rounded-lg shadow-sm p-6 mb-6">

            <h3 class="text-lg font-semibold mb-6">
                Student Teacher Information
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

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
                        Student Number
                    </p>

                    <p class="font-medium mt-1">
                        {{ $studentTeacher->student_number }}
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

            </div>

        </div>


        <!-- Evaluation Information -->
        <div class="bg-white rounded-lg shadow-sm p-6 mb-6">

            <h3 class="text-lg font-semibold mb-6">
                Evaluation Information
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>

                    <p class="text-sm text-gray-500">
                        Evaluation Type
                    </p>

                    <p class="font-medium mt-1">
                        {{ ucwords(
                            str_replace(
                                '_',
                                ' ',
                                $evaluation->evaluation_type
                            )
                        ) }}
                    </p>

                </div>


                <div>

                    <p class="text-sm text-gray-500">
                        Evaluation Date
                    </p>

                    <p class="font-medium mt-1">
                        {{ $evaluation->evaluation_date?->format('F d, Y') ?? '—' }}
                    </p>

                </div>


                <div>

                    <p class="text-sm text-gray-500">
                        Evaluator
                    </p>

                    <p class="font-medium mt-1">
                        {{ $evaluation->evaluator?->name ?? '—' }}
                    </p>

                </div>


                <div>

                    <p class="text-sm text-gray-500">
                        Status
                    </p>

                    <span class="inline-flex px-3 py-1 mt-1 text-sm rounded-full bg-gray-200">
                        {{ ucfirst($evaluation->status) }}
                    </span>

                </div>


                <div>

                    <p class="text-sm text-gray-500">
                        Partner School
                    </p>

                    <p class="font-medium mt-1">
                        {{ $evaluation->deployment?->partnerSchool?->school_name ?? '—' }}
                    </p>

                </div>


                <div>

                    <p class="text-sm text-gray-500">
                        Assigned Teacher
                    </p>

                    <p class="font-medium mt-1">

                        {{ $evaluation->deployment?->teacher?->first_name }}
                        {{ $evaluation->deployment?->teacher?->last_name }}

                    </p>

                </div>

            </div>

        </div>


        <!-- Scores -->
        <div class="bg-white rounded-lg shadow-sm overflow-hidden mb-6">

            <div class="px-6 py-5 border-b border-gray-200">

                <h3 class="text-lg font-semibold">
                    Evaluation Scores
                </h3>

                <p class="text-sm text-gray-500 mt-1">
                    Scores recorded by the evaluator.
                </p>

            </div>


            <div class="overflow-x-auto">

                <table class="w-full text-left">

                    <thead class="bg-gray-50 border-b">

                        <tr>

                            <th class="px-6 py-4 text-sm font-semibold">
                                Category
                            </th>

                            <th class="px-6 py-4 text-sm font-semibold">
                                Criterion
                            </th>

                            <th class="px-6 py-4 text-sm font-semibold">
                                Score
                            </th>

                            <th class="px-6 py-4 text-sm font-semibold">
                                Remarks
                            </th>

                        </tr>

                    </thead>


                    <tbody class="divide-y divide-gray-200">

                        @forelse ($evaluation->scores as $score)

                            <tr class="hover:bg-gray-50">

                                <td class="px-6 py-4">
                                    {{ $score->criterion?->category ?? '—' }}
                                </td>


                                <td class="px-6 py-4 font-medium">
                                    {{ $score->criterion?->criterion_name ?? '—' }}
                                </td>


                                <td class="px-6 py-4 font-medium">

                                    {{ number_format((float) $score->score, 2) }}

                                    @if ($score->criterion?->max_score !== null)

                                        <span class="text-xs text-gray-500">
                                            / {{ number_format((float) $score->criterion->max_score, 2) }}
                                        </span>

                                    @endif

                                </td>


                                <td class="px-6 py-4">
                                    {{ $score->remarks ?? '—' }}
                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td
                                    colspan="4"
                                    class="px-6 py-12 text-center text-gray-500"
                                >
                                    No scores have been recorded for this evaluation.
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>


        <!-- Overall Remarks -->
        <div class="bg-white rounded-lg shadow-sm p-6 mb-6">

            <h3 class="text-lg font-semibold mb-4">
                Overall Remarks
            </h3>

            <p class="text-gray-700 whitespace-pre-line">
                {{ $evaluation->overall_remarks ?? 'No overall remarks were provided.' }}
            </p>

        </div>


        <!-- Finalized Notice -->
        @if ($evaluation->status === 'completed')

            <div class="bg-gray-50 border border-gray-200 rounded-lg p-5">

                <p class="text-sm text-gray-600">
                    This evaluation has been marked as completed and is displayed
                    as a finalized evaluation result.
                </p>

            </div>

        @endif

    </main>

</div>

</body>

</html>