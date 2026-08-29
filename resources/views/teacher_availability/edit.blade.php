<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Teacher Availability - TeachTrack</title>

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
                        Teacher Availability
                    </p>
                </div>

                <div class="flex items-center gap-4">

                    <a
                        href="{{ route('teacher.dashboard') }}"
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
        <main class="max-w-2xl mx-auto px-6 py-8">

            <div class="mb-8">

                <h2 class="text-2xl font-bold">
                    Teacher Availability
                </h2>

                <p class="text-gray-600 mt-1">
                    Update your availability for practice-teaching assignments.
                </p>

            </div>


            @if (session('success'))

                <div class="mb-6 p-4 bg-green-100 text-green-800 rounded-md">
                    {{ session('success') }}
                </div>

            @endif


            @if ($errors->any())

                <div class="mb-6 p-4 bg-red-100 text-red-800 rounded-md">

                    <p class="font-semibold mb-2">
                        Please correct the following:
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


            <!-- Teacher Information -->
            <div class="bg-white rounded-lg shadow-sm p-6 mb-6">

                <h3 class="text-lg font-semibold mb-5">
                    Teacher Information
                </h3>

                <div class="space-y-4">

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
                            Employee Number
                        </p>

                        <p class="font-medium mt-1">
                            {{ $teacher->employee_number }}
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
                            Teacher Type
                        </p>

                        <p class="font-medium mt-1">
                            {{ $teacher->teacher_type }}
                        </p>

                    </div>

                </div>

            </div>


            <!-- Availability Form -->
            <div class="bg-white rounded-lg shadow-sm p-6">

                <h3 class="text-lg font-semibold mb-5">
                    Availability Status
                </h3>

                <form
                    method="POST"
                    action="{{ route('teacher.availability.update') }}"
                >

                    @csrf
                    @method('PUT')


                    <div class="mb-6">

                        <label
                            for="availability_status"
                            class="block text-sm font-medium text-gray-700 mb-2"
                        >
                            Current Availability
                        </label>

                        <select
                            id="availability_status"
                            name="availability_status"
                            required
                            class="w-full border border-gray-300 rounded-md px-4 py-3 bg-white"
                        >

                            <option
                                value="available"
                                {{ old('availability_status', $teacher->availability_status) === 'available' ? 'selected' : '' }}
                            >
                                Available
                            </option>

                            <option
                                value="unavailable"
                                {{ old('availability_status', $teacher->availability_status) === 'unavailable' ? 'selected' : '' }}
                            >
                                Unavailable
                            </option>

                        </select>

                        <p class="text-sm text-gray-500 mt-2">
                            Select whether you are currently available to be assigned to student teachers.
                        </p>

                    </div>


                    <div class="flex justify-end gap-3">

                        <a
                            href="{{ route('teacher.dashboard') }}"
                            class="px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50"
                        >
                            Cancel
                        </a>

                        <button
                            type="submit"
                            class="px-5 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700"
                        >
                            Save Availability
                        </button>

                    </div>

                </form>

            </div>

        </main>

    </div>

</body>
</html>