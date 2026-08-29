<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Evaluation Score - TeachTrack</title>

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
                        Edit Evaluation Score
                    </p>

                </div>

                <div class="flex items-center gap-4">

                    <a
                        href="{{ route('evaluation-scores.index') }}"
                        class="text-sm text-gray-600 hover:text-gray-900"
                    >
                        Evaluation Scores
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
        <main class="max-w-3xl mx-auto px-6 py-8">

            <div class="mb-8">

                <h2 class="text-2xl font-bold">
                    Edit Evaluation Score
                </h2>

                <p class="text-gray-600 mt-1">
                    Update the selected evaluation criterion score and remarks.
                </p>

            </div>


            <!-- Validation Errors -->
            @if ($errors->any())

                <div class="mb-6 p-4 bg-red-100 text-red-800 rounded-md">

                    <p class="font-semibold mb-2">
                        Please correct the following errors:
                    </p>

                    <ul class="list-disc list-inside text-sm">

                        @foreach ($errors->all() as $error)

                            <li>
                                {{ $error }}
                            </li>

                        @endforeach

                    </ul>

                </div>

            @endif


            <!-- Current Record -->
            <div class="bg-white rounded-lg shadow-sm p-6 mb-6">

                <h3 class="text-lg font-semibold mb-5">
                    Current Score
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <div>

                        <p class="text-sm text-gray-500">
                            Evaluation
                        </p>

                        <p class="font-medium mt-1">
                            {{ $evaluationScore->evaluation?->evaluation_type ?? '—' }}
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
                            Current Criterion
                        </p>

                        <p class="font-medium mt-1">
                            {{ $evaluationScore->criterion?->criterion_name ?? '—' }}
                        </p>

                    </div>

                    <div>

                        <p class="text-sm text-gray-500">
                            Current Score
                        </p>

                        <p class="text-2xl font-bold mt-1">
                            {{ $evaluationScore->score }}
                        </p>

                    </div>

                </div>

            </div>


            <!-- Form -->
            <form
                method="POST"
                action="{{ route('evaluation-scores.update', $evaluationScore) }}"
                class="bg-white rounded-lg shadow-sm p-6"
            >

                @csrf
                @method('PUT')


                <!-- Evaluation -->
                <div class="mb-6">

                    <label
                        for="evaluation_id"
                        class="block text-sm font-medium text-gray-700 mb-2"
                    >
                        Evaluation
                    </label>

                    <select
                        name="evaluation_id"
                        id="evaluation_id"
                        required
                        class="w-full border border-gray-300 rounded-md px-4 py-3 bg-white"
                    >

                        <option value="">
                            Select evaluation
                        </option>

                        @foreach ($evaluations as $evaluation)

                            <option
                                value="{{ $evaluation->id }}"
                                {{ old('evaluation_id', $evaluationScore->evaluation_id) == $evaluation->id ? 'selected' : '' }}
                            >

                                {{ $evaluation->deployment?->studentTeacher?->last_name }},
                                {{ $evaluation->deployment?->studentTeacher?->first_name }}

                                —

                                {{ $evaluation->evaluation_type }}

                                —

                                {{ $evaluation->evaluation_date?->format('M d, Y') ?? 'No date' }}

                            </option>

                        @endforeach

                    </select>

                </div>


                <!-- Criterion -->
                <div class="mb-6">

                    <label
                        for="criterion_id"
                        class="block text-sm font-medium text-gray-700 mb-2"
                    >
                        Evaluation Criterion
                    </label>

                    <select
                        name="criterion_id"
                        id="criterion_id"
                        required
                        class="w-full border border-gray-300 rounded-md px-4 py-3 bg-white"
                    >

                        <option value="">
                            Select criterion
                        </option>

                        @foreach ($criteria as $criterion)

                            <option
                                value="{{ $criterion->id }}"
                                {{ old('criterion_id', $evaluationScore->criterion_id) == $criterion->id ? 'selected' : '' }}
                            >

                                {{ $criterion->category }}

                                —

                                {{ $criterion->criterion_name }}

                                —
                                Max: {{ $criterion->max_score }}

                            </option>

                        @endforeach

                    </select>

                </div>


                <!-- Score -->
                <div class="mb-6">

                    <label
                        for="score"
                        class="block text-sm font-medium text-gray-700 mb-2"
                    >
                        Score
                    </label>

                    <input
                        type="number"
                        name="score"
                        id="score"
                        value="{{ old('score', $evaluationScore->score) }}"
                        min="0"
                        step="0.01"
                        required
                        class="w-full border border-gray-300 rounded-md px-4 py-3"
                    >

                    <p class="text-xs text-gray-500 mt-2">
                        The score cannot exceed the maximum score defined for the selected criterion.
                    </p>

                </div>


                <!-- Remarks -->
                <div class="mb-6">

                    <label
                        for="remarks"
                        class="block text-sm font-medium text-gray-700 mb-2"
                    >
                        Remarks
                    </label>

                    <textarea
                        name="remarks"
                        id="remarks"
                        rows="5"
                        class="w-full border border-gray-300 rounded-md px-4 py-3"
                        placeholder="Enter remarks about this score..."
                    >{{ old('remarks', $evaluationScore->remarks) }}</textarea>

                </div>


                <!-- Actions -->
                <div class="flex justify-end gap-3">

                    <a
                        href="{{ route('evaluation-scores.show', $evaluationScore) }}"
                        class="px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50"
                    >
                        Cancel
                    </a>

                    <button
                        type="submit"
                        class="px-5 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700"
                    >
                        Update Score
                    </button>

                </div>

            </form>

        </main>

    </div>

</body>

</html>