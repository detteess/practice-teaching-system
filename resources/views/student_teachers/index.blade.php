<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Teachers - TeachTrack</title>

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
                        Student Teacher Management
                    </p>
                </div>

                <div class="flex items-center gap-4">

                    <span class="text-sm font-medium">
                        {{ auth()->user()->name }}
                    </span>

                    <a
                        href="{{ route('coordinator.dashboard') }}"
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
                        Student Teachers
                    </h2>

                    <p class="text-gray-600 mt-1">
                        Manage registered student teacher records.
                    </p>
                </div>

                <a
                    href="{{ route('student-teachers.create') }}"
                    class="px-4 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700"
                >
                    Add Student Teacher
                </a>

            </div>

            <!-- Success Message -->
            @if (session('success'))
                <div class="mb-6 p-4 bg-green-100 text-green-800 rounded-md">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Student Teacher Table -->
            <div class="bg-white rounded-lg shadow-sm overflow-hidden">

                <div class="overflow-x-auto">

                    <table class="w-full text-left">

                        <thead class="bg-gray-50 border-b">
                            <tr>
                                <th class="px-6 py-4 text-sm font-semibold">
                                    Student Number
                                </th>

                                <th class="px-6 py-4 text-sm font-semibold">
                                    Name
                                </th>

                                <th class="px-6 py-4 text-sm font-semibold">
                                    Program
                                </th>

                                <th class="px-6 py-4 text-sm font-semibold">
                                    Major
                                </th>

                                <th class="px-6 py-4 text-sm font-semibold">
                                    Year Level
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

                            @forelse ($studentTeachers as $studentTeacher)

                                <tr class="hover:bg-gray-50">

                                    <td class="px-6 py-4">
                                        {{ $studentTeacher->student_number }}
                                    </td>

                                    <td class="px-6 py-4">
                                        {{ $studentTeacher->last_name }},
                                        {{ $studentTeacher->first_name }}
                                        {{ $studentTeacher->middle_name }}
                                    </td>

                                    <td class="px-6 py-4">
                                        {{ $studentTeacher->program }}
                                    </td>

                                    <td class="px-6 py-4">
                                        {{ $studentTeacher->major ?? '—' }}
                                    </td>

                                    <td class="px-6 py-4">
                                        {{ $studentTeacher->year_level }}
                                    </td>

                                    <td class="px-6 py-4">
                                        <span class="px-2 py-1 text-xs rounded-full bg-gray-200">
                                            {{ ucfirst($studentTeacher->status) }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4">

                                        <div class="flex items-center gap-2">

                                            <a
                                                href="{{ route('student-teachers.show', $studentTeacher) }}"
                                                class="text-sm text-gray-700 hover:underline"
                                            >
                                                View
                                            </a>

                                            <a
                                                href="{{ route('student-teachers.edit', $studentTeacher) }}"
                                                class="text-sm text-gray-700 hover:underline"
                                            >
                                                Edit
                                            </a>

                                            <form
                                                method="POST"
                                                action="{{ route('student-teachers.destroy', $studentTeacher) }}"
                                                onsubmit="return confirm('Are you sure you want to delete this student teacher?');"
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
                                        class="px-6 py-10 text-center text-gray-500"
                                    >
                                        No student teacher records found.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                <!-- Pagination -->
                @if ($studentTeachers->hasPages())
                    <div class="px-6 py-4 border-t">
                        {{ $studentTeachers->links() }}
                    </div>
                @endif

            </div>

        </main>

    </div>

</body>
</html>