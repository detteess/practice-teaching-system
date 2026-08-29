<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Student Teacher - TeachTrack</title>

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

            <div class="mb-8">
                <h2 class="text-2xl font-bold">
                    Edit Student Teacher
                </h2>

                <p class="text-gray-600 mt-1">
                    Update the student's practice-teaching information.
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
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                </div>
            @endif

            <!-- Form -->
            <form
                method="POST"
                action="{{ route('student-teachers.update', $studentTeacher) }}"
                class="bg-white rounded-lg shadow-sm p-6"
            >

                @csrf
                @method('PUT')

                <!-- Student Number -->
                <div class="mb-6">

                    <label
                        for="student_number"
                        class="block text-sm font-medium text-gray-700 mb-2"
                    >
                        Student Number
                    </label>

                    <input
                        type="text"
                        name="student_number"
                        id="student_number"
                        value="{{ old('student_number', $studentTeacher->student_number) }}"
                        required
                        maxlength="30"
                        class="w-full border-gray-300 rounded-md"
                    >

                </div>

                <!-- Name -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">

                    <div>
                        <label
                            for="first_name"
                            class="block text-sm font-medium text-gray-700 mb-2"
                        >
                            First Name
                        </label>

                        <input
                            type="text"
                            name="first_name"
                            id="first_name"
                            value="{{ old('first_name', $studentTeacher->first_name) }}"
                            required
                            maxlength="50"
                            class="w-full border-gray-300 rounded-md"
                        >
                    </div>

                    <div>
                        <label
                            for="middle_name"
                            class="block text-sm font-medium text-gray-700 mb-2"
                        >
                            Middle Name
                        </label>

                        <input
                            type="text"
                            name="middle_name"
                            id="middle_name"
                            value="{{ old('middle_name', $studentTeacher->middle_name) }}"
                            maxlength="50"
                            class="w-full border-gray-300 rounded-md"
                        >
                    </div>

                    <div>
                        <label
                            for="last_name"
                            class="block text-sm font-medium text-gray-700 mb-2"
                        >
                            Last Name
                        </label>

                        <input
                            type="text"
                            name="last_name"
                            id="last_name"
                            value="{{ old('last_name', $studentTeacher->last_name) }}"
                            required
                            maxlength="50"
                            class="w-full border-gray-300 rounded-md"
                        >
                    </div>

                </div>

                <!-- Program and Major -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">

                    <div>
                        <label
                            for="program"
                            class="block text-sm font-medium text-gray-700 mb-2"
                        >
                            Program
                        </label>

                        <input
                            type="text"
                            name="program"
                            id="program"
                            value="{{ old('program', $studentTeacher->program) }}"
                            required
                            maxlength="100"
                            class="w-full border-gray-300 rounded-md"
                        >
                    </div>

                    <div>
                        <label
                            for="major"
                            class="block text-sm font-medium text-gray-700 mb-2"
                        >
                            Major
                        </label>

                        <input
                            type="text"
                            name="major"
                            id="major"
                            value="{{ old('major', $studentTeacher->major) }}"
                            maxlength="100"
                            class="w-full border-gray-300 rounded-md"
                        >
                    </div>

                </div>

                <!-- Year Level and Contact -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">

                    <div>
                        <label
                            for="year_level"
                            class="block text-sm font-medium text-gray-700 mb-2"
                        >
                            Year Level
                        </label>

                        <select
                            name="year_level"
                            id="year_level"
                            required
                            class="w-full border-gray-300 rounded-md"
                        >

                            <option value="">Select year level</option>

                            <option
                                value="1st Year"
                                {{ old('year_level', $studentTeacher->year_level) == '1st Year' ? 'selected' : '' }}
                            >
                                1st Year
                            </option>

                            <option
                                value="2nd Year"
                                {{ old('year_level', $studentTeacher->year_level) == '2nd Year' ? 'selected' : '' }}
                            >
                                2nd Year
                            </option>

                            <option
                                value="3rd Year"
                                {{ old('year_level', $studentTeacher->year_level) == '3rd Year' ? 'selected' : '' }}
                            >
                                3rd Year
                            </option>

                            <option
                                value="4th Year"
                                {{ old('year_level', $studentTeacher->year_level) == '4th Year' ? 'selected' : '' }}
                            >
                                4th Year
                            </option>

                        </select>
                    </div>

                    <div>
                        <label
                            for="contact_number"
                            class="block text-sm font-medium text-gray-700 mb-2"
                        >
                            Contact Number
                        </label>

                        <input
                            type="text"
                            name="contact_number"
                            id="contact_number"
                            value="{{ old('contact_number', $studentTeacher->contact_number) }}"
                            maxlength="20"
                            class="w-full border-gray-300 rounded-md"
                        >
                    </div>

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
                        class="w-full border-gray-300 rounded-md"
                    >

                        <option
                            value="active"
                            {{ old('status', $studentTeacher->status) == 'active' ? 'selected' : '' }}
                        >
                            Active
                        </option>

                        <option
                            value="inactive"
                            {{ old('status', $studentTeacher->status) == 'inactive' ? 'selected' : '' }}
                        >
                            Inactive
                        </option>

                        <option
                            value="completed"
                            {{ old('status', $studentTeacher->status) == 'completed' ? 'selected' : '' }}
                        >
                            Completed
                        </option>

                    </select>

                </div>

                <!-- Actions -->
                <div class="flex justify-end gap-3">

                    <a
                        href="{{ route('student-teachers.show', $studentTeacher) }}"
                        class="px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50"
                    >
                        Cancel
                    </a>

                    <button
                        type="submit"
                        class="px-4 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700"
                    >
                        Update Student Teacher
                    </button>

                </div>

            </form>

        </main>

    </div>

</body>
</html>