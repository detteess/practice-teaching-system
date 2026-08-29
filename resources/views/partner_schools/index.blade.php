<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Partner Schools - TeachTrack</title>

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
                        Partner School Management
                    </p>
                </div>

                <div class="flex items-center gap-4">

                    <span class="text-sm font-medium">
                        {{ auth()->user()->name }}
                    </span>

                    <a
                        href="{{ auth()->user()->role === 'practice_teaching_coordinator'
                            ? route('coordinator.dashboard')
                            : route('admin.dashboard') }}"
                        class="text-sm text-gray-600 hover:text-gray-900"
                    >
                        Dashboard
                    </a>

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

            <div class="flex justify-between items-center mb-6">

                <div>
                    <h2 class="text-2xl font-bold">
                        Partner Schools
                    </h2>

                    <p class="text-gray-600 mt-1">
                        Manage schools participating in practice teaching.
                    </p>
                </div>

                <a
                    href="{{ route('partner-schools.create') }}"
                    class="px-4 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700"
                >
                    Add Partner School
                </a>

            </div>

            <!-- Success Message -->
            @if (session('success'))
                <div class="mb-6 p-4 bg-green-100 text-green-800 rounded-md">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Partner Schools Table -->
            <div class="bg-white rounded-lg shadow-sm overflow-hidden">

                <div class="overflow-x-auto">

                    <table class="w-full text-left">

                        <thead class="bg-gray-50 border-b">
                            <tr>
                                <th class="px-6 py-4 text-sm font-semibold">
                                    School Name
                                </th>

                                <th class="px-6 py-4 text-sm font-semibold">
                                    Type
                                </th>

                                <th class="px-6 py-4 text-sm font-semibold">
                                    Address
                                </th>

                                <th class="px-6 py-4 text-sm font-semibold">
                                    Contact Person
                                </th>

                                <th class="px-6 py-4 text-sm font-semibold">
                                    Contact Number
                                </th>

                                <th class="px-6 py-4 text-sm font-semibold">
                                    Email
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

                            @forelse ($partnerSchools as $partnerSchool)

                                <tr class="hover:bg-gray-50">

                                    <td class="px-6 py-4">
                                        {{ $partnerSchool->school_name }}
                                    </td>

                                    <td class="px-6 py-4">
                                        {{ ucfirst($partnerSchool->school_type) }}
                                    </td>

                                    <td class="px-6 py-4">
                                        {{ $partnerSchool->address }}
                                    </td>

                                    <td class="px-6 py-4">
                                        {{ $partnerSchool->contact_person ?? '—' }}
                                    </td>

                                    <td class="px-6 py-4">
                                        {{ $partnerSchool->contact_number ?? '—' }}
                                    </td>

                                    <td class="px-6 py-4">
                                        {{ $partnerSchool->email ?? '—' }}
                                    </td>

                                    <td class="px-6 py-4">
                                        <span class="px-2 py-1 text-xs rounded-full bg-gray-200">
                                            {{ ucfirst($partnerSchool->status) }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4">

                                        <div class="flex items-center gap-2">

                                            <a
                                                href="{{ route('partner-schools.show', $partnerSchool) }}"
                                                class="text-sm text-gray-700 hover:underline"
                                            >
                                                View
                                            </a>

                                            <a
                                                href="{{ route('partner-schools.edit', $partnerSchool) }}"
                                                class="text-sm text-gray-700 hover:underline"
                                            >
                                                Edit
                                            </a>

                                            <form
                                                method="POST"
                                                action="{{ route('partner-schools.destroy', $partnerSchool) }}"
                                                onsubmit="return confirm('Are you sure you want to delete this partner school?');"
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
                                        colspan="8"
                                        class="px-6 py-10 text-center text-gray-500"
                                    >
                                        No partner school records found.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                <!-- Pagination -->
                @if ($partnerSchools->hasPages())
                    <div class="px-6 py-4 border-t">
                        {{ $partnerSchools->links() }}
                    </div>
                @endif

            </div>

        </main>

    </div>

</body>
</html>