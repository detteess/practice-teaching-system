<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Teacher - TeachTrack</title>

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

            <div class="mb-8">
                <h2 class="text-2xl font-bold">
                    Edit Teacher
                </h2>

                <p class="text-gray-600 mt-1">
                    Update the teacher's information and availability.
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
                action="{{ route('teachers.update', $teacher) }}"
                class="bg-white rounded-lg shadow-sm p-6"
            >

                @csrf
                @method('PUT')

                <!-- Employee Number -->
                <div class="mb-6">

                    <label
                        for="employee_number"
                        class="block text-sm font-medium text-gray-700 mb-2"
                    >
                        Employee Number
                    </label>

                    <input
                        type="text"
                        name="employee_number"
                        id="employee_number"
                        value="{{ old('employee_number', $teacher->employee_number) }}"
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
                            value="{{ old('first_name', $teacher->first_name) }}"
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
                            value="{{ old('middle_name', $teacher->middle_name) }}"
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
                            value="{{ old('last_name', $teacher->last_name) }}"
                            required
                            maxlength="50"
                            class="w-full border-gray-300 rounded-md"
                        >
                    </div>

                </div>

                <!-- Department -->
                <div class="mb-6">

                    <label
                        for="department"
                        class="block text-sm font-medium text-gray-700 mb-2"
                    >
                        Department
                    </label>

                    <input
                        type="text"
                        name="department"
                        id="department"
                        value="{{ old('department', $teacher->department) }}"
                        required
                        maxlength="100"
                        class="w-full border-gray-300 rounded-md"
                    >

                </div>

                <!-- Specialization -->
                <div class="mb-6">

                    <label
                        for="specialization"
                        class="block text-sm font-medium text-gray-700 mb-2"
                    >
                        Specialization
                    </label>

                    <input
                        type="text"
                        name="specialization"
                        id="specialization"
                        value="{{ old('specialization', $teacher->specialization) }}"
                        maxlength="100"
                        class="w-full border-gray-300 rounded-md"
                    >

                </div>

                <!-- Teacher Type -->
                <div class="mb-6">

                    <label
                        for="teacher_type"
                        class="block text-sm font-medium text-gray-700 mb-2"
                    >
                        Teacher Type
                    </label>

                    <select
                        name="teacher_type"
                        id="teacher_type"
                        required
                        class="w-full border-gray-300 rounded-md"
                    >

                        <option value="">
                            Select teacher type
                        </option>

                        <option
                            value="supervising_teacher"
                            {{ old('teacher_type', $teacher->teacher_type) == 'supervising_teacher' ? 'selected' : '' }}
                        >
                            Supervising Teacher
                        </option>

                        <option
                            value="cooperating_teacher"
                            {{ old('teacher_type', $teacher->teacher_type) == 'cooperating_teacher' ? 'selected' : '' }}
                        >
                            Cooperating Teacher
                        </option>

                    </select>

                </div>

                <!-- Contact Number -->
                <div class="mb-6">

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
                        value="{{ old('contact_number', $teacher->contact_number) }}"
                        maxlength="20"
                        class="w-full border-gray-300 rounded-md"
                    >

                </div>

                <!-- Availability -->
                <div class="mb-6">

                    <label
                        for="availability_status"
                        class="block text-sm font-medium text-gray-700 mb-2"
                    >
                        Availability Status
                    </label>

                    <select
                        name="availability_status"
                        id="availability_status"
                        required
                        class="w-full border-gray-300 rounded-md"
                    >

                        <option
                            value="unavailable"
                            {{ old('availability_status', $teacher->availability_status) == 'unavailable' ? 'selected' : '' }}
                        >
                            Unavailable
                        </option>

                        <option
                            value="available"
                            {{ old('availability_status', $teacher->availability_status) == 'available' ? 'selected' : '' }}
                        >
                            Available
                        </option>

                    </select>

                </div>

                <!-- Actions -->
                <div class="flex justify-end gap-3">

                    <a
                        href="{{ route('teachers.show', $teacher) }}"
                        class="px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50"
                    >
                        Cancel
                    </a>

                    <button
                        type="submit"
                        class="px-4 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700"
                    >
                        Update Teacher
                    </button>

                </div>

            </form>

        </main>

    </div>

</body>
</html>