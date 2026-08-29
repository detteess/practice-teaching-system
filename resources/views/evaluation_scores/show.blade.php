<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Evaluation Score Details - TeachTrack</title>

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
                        Evaluation Score Details
                    </p>

                </div>

                <div class="flex items-center gap-4">

                    <a
                        href="{{ route('evaluation-scores.index') }}"
                        class="text-sm text-gray-600 hover:text-gray-900"
                    >
                        Evaluation Scores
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


            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">

                <div>

                    <h2 class="text-2xl font-bold">
                        Evaluation Score Details
                    </h2>

                    <p class="text-gray-600 mt-1">
                        View the evaluation, criterion, score, and remarks.
                    </p>

                </div>

                <div class="flex gap-3">

                    <a
                        href="{{ route('evaluation-scores.edit', $evaluationScore) }}"
                        class="px-4 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700"
                    >
                        Edit
                    </a>

                    <a
                        href="{{ route('evaluation-scores.index') }}"
                        class="px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50"
                    >
                        Back
                    </a>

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
                            {{ $evaluationScore->evaluation?->evaluation_type ?? '—' }}
                        </p>

                    </div>


                    <div>

                        <p class="text-sm text-gray-500">
                            Evaluation Date
                        </p>

                        <p class="font-medium mt-1">
                            {{ $evaluationScore->evaluation?->evaluation_date?->format('F d, Y') ?? '—' }}
                        </p>

                    </div>


                    <div>

                        <p class="text-sm text-gray-500">
                            Student Teacher
                        </p>

                        <p class="font-medium mt-1">

                            {{ $evaluationScore->evaluation?->deployment?->studentTeacher?->first_name }}
                            {{ $evaluationScore->evaluation?->deployment?->studentTeacher?->last_name }}

                        </p>

                    </div>


                    <div>

                        <p class="text-sm text-gray-500">
                            Student Number
                        </p>

                        <p class="font-medium mt-1">
                            {{ $evaluationScore->evaluation?->deployment?->studentTeacher?->student_number ?? '—' }}
                        </p>

                    </div>


                    <div>

                        <p class="text-sm text-gray-500">
                            Partner School
                        </p>

                        <p class="font-medium mt-1">
                            {{ $evaluationScore->evaluation?->deployment?->partnerSchool?->school_name ?? '—' }}
                        </p>

                    </div>


                    <div>

                        <p class="text-sm text-gray-500">
                            Teacher
                        </p>

                        <p class="font-medium mt-1">

                            {{ $evaluationScore->evaluation?->deployment?->teacher?->first_name }}
                            {{ $evaluationScore->evaluation?->deployment?->teacher?->last_name }}

                        </p>

                    </div>

                </div>

            </div>


            <!-- Criterion and Score -->
            <div class="bg-white rounded-lg shadow-sm p-6 mb-6">

                <h3 class="text-lg font-semibold mb-6">
                    Score Information
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <div>

                        <p class="text-sm text-gray-500">
                            Category
                        </p>

                        <p class="font-medium mt-1">
                            {{ $evaluationScore->criterion?->category ?? '—' }}
                        </p>

                    </div>


                    <div>

                        <p class="text-sm text-gray-500">
                            Criterion
                        </p>

                        <p class="font-medium mt-1">
                            {{ $evaluationScore->criterion?->criterion_name ?? '—' }}
                        </p>

                    </div>


                    <div>

                        <p class="text-sm text-gray-500">
                            Maximum Score
                        </p>

                        <p class="font-medium mt-1">
                            {{ $evaluationScore->criterion?->max_score ?? '—' }}
                        </p>

                    </div>


                    <div>

                        <p class="text-sm text-gray-500">
                            Recorded Score
                        </p>

                        <p class="text-2xl font-bold mt-1">

                            {{ $evaluationScore->score }}

                            @if ($evaluationScore->criterion?->max_score !== null)

                                <span class="text-sm text-gray-500 font-normal">
                                    / {{ $evaluationScore->criterion->max_score }}
                                </span>

                            @endif

                        </p>

                    </div>

                </div>

            </div>


            <!-- Remarks -->
            <div class="bg-white rounded-lg shadow-sm p-6 mb-6">

                <h3 class="text-lg font-semibold mb-4">
                    Remarks
                </h3>

                <p class="text-gray-700 whitespace-pre-line">
                    {{ $evaluationScore->remarks ?? 'No remarks available.' }}
                </p>

            </div>


            <!-- Actions -->
            <div class="flex justify-between items-center">

                <a
                    href="{{ route('evaluation-scores.index') }}"
                    class="px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50"
                >
                    Back to Scores
                </a>

                <form
                    method="POST"
                    action="{{ route('evaluation-scores.destroy', $evaluationScore) }}"
                    onsubmit="return confirm('Are you sure you want to delete this evaluation score?');"
                >

                    @csrf
                    @method('DELETE')

                    <button
                        type="submit"
                        class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700"
                    >
                        Delete Score
                    </button>

                </form>

            </div>

        </main>

    </div>

</body>

</html>