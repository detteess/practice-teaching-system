<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Teacher Details - TeachTrack</title>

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

                    <a
                        href="{{ route('student-teachers.index') }}"
                        class="text-sm text-gray-600 hover:text-gray-900"
                    >
                        Back to Student Teachers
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
                        Student Teacher Details
                    </h2>

                    <p class="text-gray-600 mt-1">
                        View complete student teacher information.
                    </p>
                </div>

                <a
                    href="{{ route('student-teachers.edit', $studentTeacher) }}"
                    class="px-4 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700"
                >
                    Edit
                </a>

            </div>

            <!-- Student Information -->
            <div class="bg-white rounded-lg shadow-sm p-6">

                <h3 class="text-lg font-semibold mb-6">
                    Personal Information
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <div>
                        <p class="text-sm text-gray-500">
                            Student Number
                        </p>

                        <p class="font-medium mt-1">
                            {{ $studentTeacher->student_number }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">
                            Full Name
                        </p>

                        <p class="font-medium mt-1">
                            {{ $studentTeacher->first_name }}
                            {{ $studentTeacher->middle_name }}
                            {{ $studentTeacher->last_name }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">
                            Program
                        </p>

                        <p class="font-medium mt-1">
                            {{ $studentTeacher->program }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">
                            Major
                        </p>

                        <p class="font-medium mt-1">
                            {{ $studentTeacher->major ?? '—' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">
                            Year Level
                        </p>

                        <p class="font-medium mt-1">
                            {{ $studentTeacher->year_level }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">
                            Contact Number
                        </p>

                        <p class="font-medium mt-1">
                            {{ $studentTeacher->contact_number ?? '—' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">
                            Account User ID
                        </p>

                        <p class="font-medium mt-1">
                            {{ $studentTeacher->user_id }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">
                            Status
                        </p>

                        <p class="mt-1">
                            <span class="px-3 py-1 text-sm rounded-full bg-gray-200">
                                {{ ucfirst($studentTeacher->status) }}
                            </span>
                        </p>
                    </div>

                </div>

            </div>

            <!-- Actions -->
            <div class="mt-6 flex justify-between items-center">

                <a
                    href="{{ route('student-teachers.index') }}"
                    class="px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50"
                >
                    Back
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