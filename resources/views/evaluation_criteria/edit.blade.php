<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Edit Evaluation Criterion - TeachTrack</title>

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
    <main class="max-w-3xl mx-auto px-6 py-8">

        <!-- Header -->
        <div class="mb-8">

            <h2 class="text-2xl font-bold">
                Edit Evaluation Criterion
            </h2>

            <p class="text-gray-600 mt-1">
                Update the criterion used to evaluate student teachers.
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


        <!-- Form -->
        <form
            method="POST"
            action="{{ route(
                'evaluation-criteria.update',
                $evaluationCriterion
            ) }}"
            class="bg-white rounded-lg shadow-sm p-6"
        >

            @csrf
            @method('PUT')


            <!-- Criterion Name -->
            <div class="mb-6">

                <label
                    for="criterion_name"
                    class="block text-sm font-medium text-gray-700 mb-2"
                >
                    Criterion Name
                </label>

                <input
                    type="text"
                    name="criterion_name"
                    id="criterion_name"
                    value="{{ old(
                        'criterion_name',
                        $evaluationCriterion->criterion_name
                    ) }}"
                    maxlength="150"
                    required
                    class="w-full border border-gray-300 rounded-md px-4 py-3"
                >

            </div>


            <!-- Category -->
            <div class="mb-6">

                <label
                    for="category"
                    class="block text-sm font-medium text-gray-700 mb-2"
                >
                    Category
                </label>

                <input
                    type="text"
                    name="category"
                    id="category"
                    value="{{ old(
                        'category',
                        $evaluationCriterion->category
                    ) }}"
                    maxlength="100"
                    required
                    class="w-full border border-gray-300 rounded-md px-4 py-3"
                >

            </div>


            <!-- Description -->
            <div class="mb-6">

                <label
                    for="description"
                    class="block text-sm font-medium text-gray-700 mb-2"
                >
                    Description
                </label>

                <textarea
                    name="description"
                    id="description"
                    rows="5"
                    class="w-full border border-gray-300 rounded-md px-4 py-3"
                    placeholder="Describe what this criterion measures..."
                >{{ old(
                    'description',
                    $evaluationCriterion->description
                ) }}</textarea>

            </div>


            <!-- Maximum Score -->
            <div class="mb-6">

                <label
                    for="max_score"
                    class="block text-sm font-medium text-gray-700 mb-2"
                >
                    Maximum Score
                </label>

                <input
                    type="number"
                    name="max_score"
                    id="max_score"
                    value="{{ old(
                        'max_score',
                        $evaluationCriterion->max_score
                    ) }}"
                    min="1"
                    step="0.01"
                    required
                    class="w-full border border-gray-300 rounded-md px-4 py-3"
                >

                <p class="text-xs text-gray-500 mt-2">
                    Scores recorded for this criterion cannot exceed this value.
                </p>

            </div>


            <!-- Status -->
            <div class="mb-6">

                <label
                    for="status"
                    class="block text-sm font-medium text-gray-700 mb-2"
                >
                    Status
                </label>

                <select
                    name="status"
                    id="status"
                    required
                    class="w-full border border-gray-300 rounded-md px-4 py-3 bg-white"
                >

                    <option
                        value="active"
                        {{ old(
                            'status',
                            $evaluationCriterion->status
                        ) === 'active' ? 'selected' : '' }}
                    >
                        Active
                    </option>

                    <option
                        value="inactive"
                        {{ old(
                            'status',
                            $evaluationCriterion->status
                        ) === 'inactive' ? 'selected' : '' }}
                    >
                        Inactive
                    </option>

                </select>

            </div>


            <!-- Actions -->
            <div class="flex justify-end gap-3">

                <a
                    href="{{ route(
                        'evaluation-criteria.show',
                        $evaluationCriterion
                    ) }}"
                    class="px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50"
                >
                    Cancel
                </a>

                <button
                    type="submit"
                    class="px-5 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700"
                >
                    Update Criterion
                </button>

            </div>

        </form>

    </main>

</div>

</body>

</html>