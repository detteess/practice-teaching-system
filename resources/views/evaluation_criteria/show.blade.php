<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Criterion Details - TeachTrack</title>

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
                    Evaluation Criteria Management
                </p>

            </div>

            <div class="flex items-center gap-4">

                <a
                    href="{{ route('evaluation-criteria.index') }}"
                    class="text-sm text-gray-600 hover:text-gray-900"
                >
                    Criteria
                </a>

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
    <main class="max-w-4xl mx-auto px-6 py-8">

        @if (session('success'))

            <div class="mb-6 p-4 bg-green-100 text-green-800 rounded-md">
                {{ session('success') }}
            </div>

        @endif


        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">

            <div>

                <h2 class="text-2xl font-bold">
                    Criterion Details
                </h2>

                <p class="text-gray-600 mt-1">
                    View the evaluation criterion and its recorded scores.
                </p>

            </div>

            <div class="flex gap-3">

                <a
                    href="{{ route('evaluation-criteria.edit', $evaluationCriterion) }}"
                    class="px-4 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700"
                >
                    Edit
                </a>

                <a
                    href="{{ route('evaluation-criteria.index') }}"
                    class="px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50"
                >
                    Back
                </a>

            </div>

        </div>


        <!-- Criterion Information -->
        <div class="bg-white rounded-lg shadow-sm p-6 mb-6">

            <h3 class="text-lg font-semibold mb-6">
                Criterion Information
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>

                    <p class="text-sm text-gray-500">
                        Criterion Name
                    </p>

                    <p class="font-medium mt-1">
                        {{ $evaluationCriterion->criterion_name }}
                    </p>

                </div>


                <div>

                    <p class="text-sm text-gray-500">
                        Category
                    </p>

                    <p class="font-medium mt-1">
                        {{ $evaluationCriterion->category }}
                    </p>

                </div>


                <div>

                    <p class="text-sm text-gray-500">
                        Maximum Score
                    </p>

                    <p class="text-2xl font-bold mt-1">
                        {{ number_format((float) $evaluationCriterion->max_score, 2) }}
                    </p>

                </div>


                <div>

                    <p class="text-sm text-gray-500">
                        Status
                    </p>

                    <p class="mt-1">

                        <span class="inline-flex px-3 py-1 text-sm rounded-full bg-gray-200">
                            {{ ucfirst($evaluationCriterion->status) }}
                        </span>

                    </p>

                </div>


                <div class="md:col-span-2">

                    <p class="text-sm text-gray-500">
                        Description
                    </p>

                    <p class="font-medium mt-1 whitespace-pre-line">
                        {{ $evaluationCriterion->description ?? 'No description available.' }}
                    </p>

                </div>

            </div>

        </div>


        <!-- Recorded Scores -->
        <div class="bg-white rounded-lg shadow-sm overflow-hidden mb-6">

            <div class="px-6 py-5 border-b border-gray-200">

                <h3 class="text-lg font-semibold">
                    Recorded Scores
                </h3>

                <p class="text-sm text-gray-500 mt-1">
                    Scores that have used this evaluation criterion.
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
                                Evaluation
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

                        @forelse ($evaluationCriterion->scores as $score)

                            <tr class="hover:bg-gray-50">

                                <td class="px-6 py-4">

                                    @if ($score->evaluation?->deployment?->studentTeacher)

                                        <div class="font-medium">

                                            {{ $score->evaluation->deployment->studentTeacher->last_name }},
                                            {{ $score->evaluation->deployment->studentTeacher->first_name }}

                                        </div>

                                        <div class="text-xs text-gray-500 mt-1">

                                            {{ $score->evaluation->deployment->studentTeacher->student_number ?? '—' }}

                                        </div>

                                    @else

                                        —

                                    @endif

                                </td>


                                <td class="px-6 py-4">

                                    {{ $score->evaluation?->evaluation_type ?? '—' }}

                                </td>


                                <td class="px-6 py-4 font-medium">

                                    {{ number_format((float) $score->score, 2) }}

                                    @if ($evaluationCriterion->max_score !== null)

                                        <span class="text-xs text-gray-500">
                                            / {{ $evaluationCriterion->max_score }}
                                        </span>

                                    @endif

                                </td>


                                <td class="px-6 py-4">

                                    {{ $score->remarks ?? '—' }}

                                </td>


                                <td class="px-6 py-4">

                                    <a
                                        href="{{ route('evaluation-scores.show', $score) }}"
                                        class="text-sm text-gray-700 hover:underline"
                                    >
                                        View
                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td
                                    colspan="5"
                                    class="px-6 py-12 text-center text-gray-500"
                                >
                                    No scores have been recorded for this criterion yet.
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>


        <!-- Actions -->
        <div class="flex justify-between items-center">

            <a
                href="{{ route('evaluation-criteria.index') }}"
                class="px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50"
            >
                Back to Criteria
            </a>

            <form
                method="POST"
                action="{{ route('evaluation-criteria.destroy', $evaluationCriterion) }}"
                onsubmit="return confirm('Are you sure you want to delete this evaluation criterion?');"
            >

                @csrf
                @method('DELETE')

                <button
                    type="submit"
                    class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700"
                >
                    Delete Criterion
                </button>

            </form>

        </div>

    </main>

</div>

</body>

</html>