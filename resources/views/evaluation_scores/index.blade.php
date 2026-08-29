<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Evaluation Scores - TeachTrack</title>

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
                        Evaluation Score Management
                    </p>

                </div>

                <div class="flex items-center gap-4">

                    <a
                        href="{{ auth()->user()->role === 'super_admin'
                            ? route('admin.dashboard')
                            : route('coordinator.dashboard') }}"
                        class="text-sm text-gray-600 hover:text-gray-900"
                    >
                        Dashboard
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
        <main class="max-w-7xl mx-auto px-6 py-8">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">

                <div>

                    <h2 class="text-2xl font-bold">
                        Evaluation Scores
                    </h2>

                    <p class="text-gray-600 mt-1">
                        Manage individual scores recorded for evaluation criteria.
                    </p>

                </div>

                <a
                    href="{{ route('evaluation-scores.create') }}"
                    class="inline-flex items-center justify-center px-5 py-2.5 bg-gray-800 text-white rounded-md hover:bg-gray-700"
                >
                    Add Score
                </a>

            </div>


            <!-- Success Message -->
            @if (session('success'))

                <div class="mb-6 p-4 bg-green-100 text-green-800 rounded-md">
                    {{ session('success') }}
                </div>

            @endif


            <!-- Score Records -->
            <div class="bg-white rounded-lg shadow-sm overflow-hidden">

                <div class="px-6 py-5 border-b border-gray-200">

                    <h3 class="text-lg font-semibold">
                        Score Records
                    </h3>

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
                                    Actions
                                </th>

                            </tr>

                        </thead>


                        <tbody class="divide-y divide-gray-200">

                            @forelse ($scores as $score)

                                <tr class="hover:bg-gray-50">

                                    <!-- Student Teacher -->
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


                                    <!-- Evaluation -->
                                    <td class="px-6 py-4">

                                        {{ $score->evaluation?->evaluation_type ?? '—' }}

                                        @if ($score->evaluation?->evaluation_date)

                                            <div class="text-xs text-gray-500 mt-1">

                                                {{ $score->evaluation->evaluation_date->format('M d, Y') }}

                                            </div>

                                        @endif

                                    </td>


                                    <!-- Category -->
                                    <td class="px-6 py-4">

                                        {{ $score->criterion?->category ?? '—' }}

                                    </td>


                                    <!-- Criterion -->
                                    <td class="px-6 py-4">

                                        {{ $score->criterion?->criterion_name ?? '—' }}

                                    </td>


                                    <!-- Score -->
                                    <td class="px-6 py-4 font-medium">

                                        {{ $score->score }}

                                        @if ($score->criterion?->max_score !== null)

                                            <span class="text-xs text-gray-500">
                                                / {{ $score->criterion->max_score }}
                                            </span>

                                        @endif

                                    </td>


                                    <!-- Remarks -->
                                    <td class="px-6 py-4">

                                        {{ $score->remarks ?? '—' }}

                                    </td>


                                    <!-- Actions -->
                                    <td class="px-6 py-4">

                                        <div class="flex items-center gap-3">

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

                                            <form
                                                method="POST"
                                                action="{{ route('evaluation-scores.destroy', $score) }}"
                                                onsubmit="return confirm('Are you sure you want to delete this evaluation score?');"
                                            >

                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="text-sm text-red-600 hover:underline"
                                                >
                                                    Delete
                                                </button>

                                            </form>

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td
                                        colspan="7"
                                        class="px-6 py-12 text-center text-gray-500"
                                    >
                                        No evaluation score records found.
                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>


                @if ($scores->hasPages())

                    <div class="px-6 py-4 border-t">
                        {{ $scores->links() }}
                    </div>

                @endif

            </div>

        </main>

    </div>

</body>

</html>