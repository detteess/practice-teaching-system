<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Evaluation Details - TeachTrack</title>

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
                    Evaluation Management
                </p>

            </div>

            <div class="flex items-center gap-4">

                <a
                    href="{{ route('evaluations.index') }}"
                    class="text-sm text-gray-600 hover:text-gray-900"
                >
                    Evaluations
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
    <main class="max-w-6xl mx-auto px-6 py-8">

        @if (session('success'))

            <div class="mb-6 p-4 bg-green-100 text-green-800 rounded-md">
                {{ session('success') }}
            </div>

        @endif


        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">

            <div>

                <h2 class="text-2xl font-bold">
                    Evaluation Details
                </h2>

                <p class="text-gray-600 mt-1">
                    View evaluation information, scores, and remarks.
                </p>

            </div>


            <div class="flex gap-3">

                <a
                    href="{{ route('evaluations.edit', $evaluation) }}"
                    class="px-4 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700"
                >
                    Edit Evaluation
                </a>

                <a
                    href="{{ route('evaluations.index') }}"
                    class="px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50"
                >
                    Back
                </a>

            </div>

        </div>


        <!-- Evaluation Summary -->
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
                    Criteria Scored
                </p>

                <h3 class="text-3xl font-bold mt-2">
                    {{ $criteriaScored }}
                </h3>

            </div>


            <div class="bg-white rounded-lg shadow-sm p-6">

                <p class="text-sm text-gray-500">
                    Evaluation Status
                </p>

                <h3 class="text-xl font-bold mt-3">
                    {{ ucfirst($evaluation->status) }}
                </h3>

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
                        {{ $evaluation->evaluation_type }}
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

                    <p class="mt-1">

                        <span class="inline-flex px-3 py-1 text-sm rounded-full bg-gray-200">
                            {{ ucfirst($evaluation->status) }}
                        </span>

                    </p>

                </div>

            </div>

        </div>


        <!-- Student Teacher -->
        <div class="bg-white rounded-lg shadow-sm p-6 mb-6">

            <h3 class="text-lg font-semibold mb-6">
                Student Teacher
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

                <div>

                    <p class="text-sm text-gray-500">
                        Full Name
                    </p>

                    <p class="font-medium mt-1">

                        {{ $evaluation->deployment?->studentTeacher?->first_name }}
                        {{ $evaluation->deployment?->studentTeacher?->middle_name }}
                        {{ $evaluation->deployment?->studentTeacher?->last_name }}

                    </p>

                </div>


                <div>

                    <p class="text-sm text-gray-500">
                        Student Number
                    </p>

                    <p class="font-medium mt-1">
                        {{ $evaluation->deployment?->studentTeacher?->student_number ?? '—' }}
                    </p>

                </div>


                <div>

                    <p class="text-sm text-gray-500">
                        Program
                    </p>

                    <p class="font-medium mt-1">
                        {{ $evaluation->deployment?->studentTeacher?->program ?? '—' }}
                    </p>

                </div>


                <div>

                    <p class="text-sm text-gray-500">
                        Major
                    </p>

                    <p class="font-medium mt-1">
                        {{ $evaluation->deployment?->studentTeacher?->major ?? '—' }}
                    </p>

                </div>

            </div>

        </div>


        <!-- Deployment Information -->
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


                <div>

                    <p class="text-sm text-gray-500">
                        Deployment Date
                    </p>

                    <p class="font-medium mt-1">
                        {{ $evaluation->deployment?->deployment_date?->format('F d, Y') ?? '—' }}
                    </p>

                </div>


                <div>

                    <p class="text-sm text-gray-500">
                        End Date
                    </p>

                    <p class="font-medium mt-1">
                        {{ $evaluation->deployment?->end_date?->format('F d, Y') ?? '—' }}
                    </p>

                </div>

            </div>

        </div>


        <!-- Evaluation Scores -->
        <div class="bg-white rounded-lg shadow-sm overflow-hidden mb-6">

            <div class="px-6 py-5 border-b border-gray-200 flex justify-between items-center">

                <div>

                    <h3 class="text-lg font-semibold">
                        Evaluation Scores
                    </h3>

                    <p class="text-sm text-gray-500 mt-1">
                        Individual scores recorded for this evaluation.
                    </p>

                </div>


                <a
                    href="{{ route('evaluation-scores.create') }}"
                    class="px-4 py-2 bg-gray-800 text-white text-sm rounded-md hover:bg-gray-700"
                >
                    Add Score
                </a>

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

                            <th class="px-6 py-4 text-sm font-semibold">
                                Action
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
                                            / {{ $score->criterion->max_score }}
                                        </span>

                                    @endif

                                </td>


                                <td class="px-6 py-4">
                                    {{ $score->remarks ?? '—' }}
                                </td>


                                <td class="px-6 py-4">

                                    <div class="flex gap-3">

                                        <a
                                            href="{{ route('evaluation-scores.show', $score) }}"
                                            class="text-sm text-gray-700 hover:underline"
                                        >
                                            View
                                        </a>

                                        <a
                                            href="{{ route('evaluation-scores.edit', $score) }}"
                                            class="text-sm text-gray-700 hover:underline"
                                        >
                                            Edit
                                        </a>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td
                                    colspan="5"
                                    class="px-6 py-12 text-center text-gray-500"
                                >
                                    No scores have been recorded for this evaluation yet.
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
                {{ $evaluation->overall_remarks ?? 'No overall remarks available.' }}
            </p>

        </div>


        <!-- Bottom Actions -->
        <div class="flex flex-col sm:flex-row justify-between gap-3">

            <a
                href="{{ route('evaluations.index') }}"
                class="px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50 text-center"
            >
                Back to Evaluations
            </a>


            <form
                method="POST"
                action="{{ route('evaluations.destroy', $evaluation) }}"
                onsubmit="return confirm('Are you sure you want to delete this evaluation?');"
            >

                @csrf
                @method('DELETE')

                <button
                    type="submit"
                    class="w-full sm:w-auto px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700"
                >
                    Delete Evaluation
                </button>

            </form>

        </div>

    </main>

</div>

</body>

</html>