<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Deployments - TeachTrack</title>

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
                        Practice Teaching Management System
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
        <main class="max-w-7xl mx-auto px-6 py-8">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">

                <div>
                    <h2 class="text-2xl font-bold">
                        Deployments
                    </h2>

                    <p class="text-gray-600 mt-1">
                        Manage practice-teaching student teacher assignments.
                    </p>
                </div>

                <a
                    href="{{ route('deployments.create') }}"
                    class="inline-flex items-center justify-center px-5 py-2.5 bg-gray-800 text-white rounded-md hover:bg-gray-700"
                >
                    Add Deployment
                </a>

            </div>


            @if (session('success'))
                <div class="mb-6 p-4 bg-green-100 text-green-800 rounded-md">
                    {{ session('success') }}
                </div>
            @endif


            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-100 text-red-800 rounded-md">

                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                </div>
            @endif


            <div class="bg-white rounded-lg shadow-sm overflow-hidden">

                <div class="px-6 py-5 border-b border-gray-200">
                    <h3 class="text-lg font-semibold">
                        Deployment Records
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
                                    Partner School
                                </th>

                                <th class="px-6 py-4 text-sm font-semibold">
                                    Teacher
                                </th>

                                <th class="px-6 py-4 text-sm font-semibold">
                                    Start Date
                                </th>

                                <th class="px-6 py-4 text-sm font-semibold">
                                    End Date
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

                            @forelse ($deployments as $deployment)

                                <tr class="hover:bg-gray-50">

                                    <td class="px-6 py-4">

                                        <div class="font-medium">
                                            {{ $deployment->studentTeacher?->last_name }},
                                            {{ $deployment->studentTeacher?->first_name }}
                                        </div>

                                        <div class="text-xs text-gray-500 mt-1">
                                            {{ $deployment->studentTeacher?->student_number ?? '—' }}
                                        </div>

                                    </td>


                                    <td class="px-6 py-4">
                                        {{ $deployment->partnerSchool?->school_name ?? '—' }}
                                    </td>


                                    <td class="px-6 py-4">

                                        @if ($deployment->teacher)

                                            {{ $deployment->teacher->last_name }},
                                            {{ $deployment->teacher->first_name }}

                                        @else
                                            —
                                        @endif

                                    </td>


                                    <td class="px-6 py-4">
                                        {{ $deployment->deployment_date?->format('M d, Y') ?? '—' }}
                                    </td>


                                    <td class="px-6 py-4">
                                        {{ $deployment->end_date?->format('M d, Y') ?? '—' }}
                                    </td>


                                    <td class="px-6 py-4">

                                        <span class="inline-flex px-3 py-1 text-xs rounded-full bg-gray-200">
                                            {{ ucfirst($deployment->status) }}
                                        </span>

                                    </td>


                                    <td class="px-6 py-4">

                                        <div class="flex items-center gap-3">

                                            <a
                                                href="{{ route('deployments.show', $deployment) }}"
                                                class="text-sm text-gray-700 hover:underline"
                                            >
                                                View
                                            </a>

                                            <a
                                                href="{{ route('deployments.edit', $deployment) }}"
                                                class="text-sm text-gray-700 hover:underline"
                                            >
                                                Edit
                                            </a>

                                            <form
                                                method="POST"
                                                action="{{ route('deployments.destroy', $deployment) }}"
                                                onsubmit="return confirm('Are you sure you want to delete this deployment?');"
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
                                        No deployment records found.
                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>


                @if ($deployments->hasPages())

                    <div class="px-6 py-4 border-t">
                        {{ $deployments->links() }}
                    </div>

                @endif

            </div>

        </main>

    </div>

</body>
</html>