<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Teacher Details - TeachTrack</title>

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
                        Teacher Management
                    </p>
                </div>

                <div class="flex items-center gap-4">

                    <a
                        href="{{ route('teachers.index') }}"
                        class="text-sm text-gray-600 hover:text-gray-900"
                    >
                        Back to Teachers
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
        <main class="max-w-4xl mx-auto px-6 py-8">

            <div class="flex justify-between items-center mb-6">

                <div>
                    <h2 class="text-2xl font-bold">
                        Teacher Details
                    </h2>

                    <p class="text-gray-600 mt-1">
                        View complete teacher information.
                    </p>
                </div>

                <a
                    href="{{ route('teachers.edit', $teacher) }}"
                    class="px-4 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700"
                >
                    Edit
                </a>

            </div>

            <!-- Teacher Information -->
            <div class="bg-white rounded-lg shadow-sm p-6">

                <h3 class="text-lg font-semibold mb-6">
                    Personal and Professional Information
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <div>
                        <p class="text-sm text-gray-500">
                            Employee Number
                        </p>

                        <p class="font-medium mt-1">
                            {{ $teacher->employee_number }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">
                            Full Name
                        </p>

                        <p class="font-medium mt-1">
                            {{ $teacher->first_name }}
                            {{ $teacher->middle_name }}
                            {{ $teacher->last_name }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">
                            Department
                        </p>

                        <p class="font-medium mt-1">
                            {{ $teacher->department }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">
                            Specialization
                        </p>

                        <p class="font-medium mt-1">
                            {{ $teacher->specialization ?? '—' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">
                            Teacher Type
                        </p>

                        <p class="font-medium mt-1">
                            {{ ucwords(str_replace('_', ' ', $teacher->teacher_type)) }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">
                            Contact Number
                        </p>

                        <p class="font-medium mt-1">
                            {{ $teacher->contact_number ?? '—' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">
                            User Account ID
                        </p>

                        <p class="font-medium mt-1">
                            {{ $teacher->user_id }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">
                            Availability Status
                        </p>

                        <p class="mt-1">
                            <span class="px-3 py-1 text-sm rounded-full bg-gray-200">
                                {{ ucfirst($teacher->availability_status) }}
                            </span>
                        </p>
                    </div>

                </div>

            </div>

            <!-- Actions -->
            <div class="mt-6 flex justify-between items-center">

                <a
                    href="{{ route('teachers.index') }}"
                    class="px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50"
                >
                    Back
                </a>

                <form
                    method="POST"
                    action="{{ route('teachers.destroy', $teacher) }}"
                    onsubmit="return confirm('Are you sure you want to delete this teacher?');"
                >
                    @csrf
                    @method('DELETE')

                    <button
                        type="submit"
                        class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700"
                    >
                        Delete
                    </button>
                </form>

            </div>

        </main>

    </div>

</body>
</html>