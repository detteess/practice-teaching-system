<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Create Evaluation - TeachTrack</title>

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

                <a
                    href="{{ route('evaluation-criteria.index') }}"
                    class="text-sm text-gray-600 hover:text-gray-900"
                >
                    Criteria
                </a>

                <a
                    href="{{ route('evaluation-scores.index') }}"
                    class="text-sm text-gray-600 hover:text-gray-900"
                >
                    Scores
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
                Create Evaluation
            </h2>

            <p class="text-gray-600 mt-1">
                Create an evaluation record for a practice-teaching deployment.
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
            action="{{ route('evaluations.store') }}"
            class="bg-white rounded-lg shadow-sm p-6"
        >

            @csrf


            <!-- Deployment -->
            <div class="mb-6">

                <label
                    for="deployment_id"
                    class="block text-sm font-medium text-gray-700 mb-2"
                >
                    Deployment
                </label>

                <select
                    name="deployment_id"
                    id="deployment_id"
                    required
                    class="w-full border border-gray-300 rounded-md px-4 py-3 bg-white"
                >

                    <option value="">
                        Select deployment
                    </option>

                    @forelse ($deployments as $deployment)

                        <option
                            value="{{ $deployment->id }}"
                            {{ old('deployment_id') == $deployment->id ? 'selected' : '' }}
                        >

                            {{ $deployment->studentTeacher?->last_name }},
                            {{ $deployment->studentTeacher?->first_name }}

                            —

                            {{ $deployment->partnerSchool?->school_name ?? 'No school' }}

                            —

                            {{ $deployment->teacher?->last_name }},
                            {{ $deployment->teacher?->first_name }}

                        </option>

                    @empty

                        <option value="" disabled>
                            No pending or active deployments available
                        </option>

                    @endforelse

                </select>

                <p class="text-xs text-gray-500 mt-2">
                    Select the practice-teaching deployment being evaluated.
                </p>

            </div>


            <!-- Evaluation Type -->
            <div class="mb-6">

                <label
                    for="evaluation_type"
                    class="block text-sm font-medium text-gray-700 mb-2"
                >
                    Evaluation Type
                </label>

                <select
                    name="evaluation_type"
                    id="evaluation_type"
                    required
                    class="w-full border border-gray-300 rounded-md px-4 py-3 bg-white"
                >

                    <option value="">
                        Select evaluation type
                    </option>

                    <option
                        value="supervising_teacher"
                        {{ old('evaluation_type') === 'supervising_teacher' ? 'selected' : '' }}
                    >
                        Supervising Teacher
                    </option>

                    <option
                        value="cooperating_teacher"
                        {{ old('evaluation_type') === 'cooperating_teacher' ? 'selected' : '' }}
                    >
                        Cooperating Teacher
                    </option>

                </select>

                <p class="text-xs text-gray-500 mt-2">
                    The evaluation type must correspond to the assigned teacher.
                </p>

            </div>


            <!-- Evaluation Date -->
            <div class="mb-6">

                <label
                    for="evaluation_date"
                    class="block text-sm font-medium text-gray-700 mb-2"
                >
                    Evaluation Date
                </label>

                <input
                    type="date"
                    name="evaluation_date"
                    id="evaluation_date"
                    value="{{ old('evaluation_date') }}"
                    required
                    class="w-full border border-gray-300 rounded-md px-4 py-3"
                >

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
                        value="draft"
                        {{ old('status', 'draft') === 'draft' ? 'selected' : '' }}
                    >
                        Draft
                    </option>

                    <option
                        value="completed"
                        {{ old('status') === 'completed' ? 'selected' : '' }}
                    >
                        Completed
                    </option>

                </select>

                <p class="text-xs text-gray-500 mt-2">
                    Use Draft while the evaluation is still being prepared, and Completed when the evaluation is finalized.
                </p>

            </div>


            <!-- Overall Remarks -->
            <div class="mb-6">

                <label
                    for="overall_remarks"
                    class="block text-sm font-medium text-gray-700 mb-2"
                >
                    Overall Remarks
                </label>

                <textarea
                    name="overall_remarks"
                    id="overall_remarks"
                    rows="5"
                    class="w-full border border-gray-300 rounded-md px-4 py-3"
                    placeholder="Enter overall evaluation remarks..."
                >{{ old('overall_remarks') }}</textarea>

            </div>


            <!-- Actions -->
            <div class="flex justify-end gap-3">

                <a
                    href="{{ route('evaluations.index') }}"
                    class="px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50"
                >
                    Cancel
                </a>

                <button
                    type="submit"
                    class="px-5 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700"
                >
                    Create Evaluation
                </button>

            </div>

        </form>

    </main>

</div>

</body>

</html>