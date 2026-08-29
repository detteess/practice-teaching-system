<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Evaluation Criteria - TeachTrack</title>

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
    <main class="max-w-7xl mx-auto px-6 py-8">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">

            <div>

                <h2 class="text-2xl font-bold">
                    Evaluation Criteria
                </h2>

                <p class="text-gray-600 mt-1">
                    Manage the criteria used when evaluating student teachers.
                </p>

            </div>

            <a
                href="{{ route('evaluation-criteria.create') }}"
                class="inline-flex items-center justify-center px-5 py-2.5 bg-gray-800 text-white rounded-md hover:bg-gray-700"
            >
                Add Criterion
            </a>

        </div>


        @if (session('success'))

            <div class="mb-6 p-4 bg-green-100 text-green-800 rounded-md">
                {{ session('success') }}
            </div>

        @endif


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


        <!-- Criteria Table -->
        <div class="bg-white rounded-lg shadow-sm overflow-hidden">

            <div class="px-6 py-5 border-b border-gray-200">

                <h3 class="text-lg font-semibold">
                    Criteria Records
                </h3>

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
                                Description
                            </th>

                            <th class="px-6 py-4 text-sm font-semibold">
                                Maximum Score
                            </th>

                            <th class="px-6 py-4 text-sm font-semibold">
                                Status
                            </th>

                            <th class="px-6 py-4 text-sm font-semibold">
                                Actions
                            </th>

                        </tr>

                    </thead>


                    <tbody class="divide-y divide-gray-200">

                        @forelse ($criteria as $criterion)

                            <tr class="hover:bg-gray-50">

                                <td class="px-6 py-4">

                                    <span class="font-medium">
                                        {{ $criterion->category }}
                                    </span>

                                </td>


                                <td class="px-6 py-4">

                                    <div class="font-medium">
                                        {{ $criterion->criterion_name }}
                                    </div>

                                </td>


                                <td class="px-6 py-4 text-sm text-gray-600">

                                    @if ($criterion->description)

                                        {{ \Illuminate\Support\Str::limit(
                                            $criterion->description,
                                            80
                                        ) }}

                                    @else

                                        —

                                    @endif

                                </td>


                                <td class="px-6 py-4 font-medium">

                                    {{ number_format((float) $criterion->max_score, 2) }}

                                </td>


                                <td class="px-6 py-4">

                                    <span class="inline-flex px-3 py-1 text-xs rounded-full bg-gray-200">

                                        {{ ucfirst($criterion->status) }}

                                    </span>

                                </td>


                                <td class="px-6 py-4">

                                    <div class="flex items-center gap-3">

                                        <a
                                            href="{{ route(
                                                'evaluation-criteria.show',
                                                $criterion
                                            ) }}"
                                            class="text-sm text-gray-700 hover:underline"
                                        >
                                            View
                                        </a>

                                        <a
                                            href="{{ route(
                                                'evaluation-criteria.edit',
                                                $criterion
                                            ) }}"
                                            class="text-sm text-gray-700 hover:underline"
                                        >
                                            Edit
                                        </a>

                                        <form
                                            method="POST"
                                            action="{{ route(
                                                'evaluation-criteria.destroy',
                                                $criterion
                                            ) }}"
                                            onsubmit="return confirm('Are you sure you want to delete this evaluation criterion?');"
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
                                    colspan="6"
                                    class="px-6 py-12 text-center text-gray-500"
                                >
                                    No evaluation criteria found.
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            @if ($criteria->hasPages())

                <div class="px-6 py-4 border-t">

                    {{ $criteria->links() }}

                </div>

            @endif

        </div>

    </main>

</div>

</body>

</html>