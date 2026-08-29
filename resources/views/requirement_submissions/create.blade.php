<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Submit Requirement - TeachTrack</title>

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
                        Requirement Submission
                    </p>
                </div>

                <a
                    href="{{ route('requirement-submissions.index') }}"
                    class="text-sm text-gray-600 hover:text-gray-900"
                >
                    Back to Submissions
                </a>

            </div>
        </nav>

        <!-- Main Content -->
        <main class="max-w-3xl mx-auto px-6 py-8">

            <div class="mb-8">

                <h2 class="text-2xl font-bold">
                    Submit Requirement
                </h2>

                <p class="text-gray-600 mt-1">
                    Upload a document for one of the active requirements.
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

            <!-- Submission Form -->
            <form
                method="POST"
                action="{{ route('requirement-submissions.store') }}"
                enctype="multipart/form-data"
                class="bg-white rounded-lg shadow-sm p-6"
            >

                @csrf

                <!-- Student Teacher -->
                @if (auth()->user()->role !== 'student_teacher')

                    <div class="mb-6">

                        <label
                            for="student_teacher_id"
                            class="block text-sm font-medium text-gray-700 mb-2"
                        >
                            Student Teacher
                        </label>

                        <select
                            name="student_teacher_id"
                            id="student_teacher_id"
                            required
                            class="w-full border-gray-300 rounded-md"
                        >

                            <option value="">
                                Select student teacher
                            </option>

                            @foreach ($studentTeachers as $studentTeacher)

                                <option
                                    value="{{ $studentTeacher->id }}"
                                    {{ old('student_teacher_id') == $studentTeacher->id ? 'selected' : '' }}
                                >
                                    {{ $studentTeacher->last_name }},
                                    {{ $studentTeacher->first_name }}
                                    —
                                    {{ $studentTeacher->student_number }}
                                </option>

                            @endforeach

                        </select>

                    </div>

                @endif

                <!-- Requirement -->
                <div class="mb-6">

                    <label
                        for="requirement_id"
                        class="block text-sm font-medium text-gray-700 mb-2"
                    >
                        Requirement
                    </label>

                    <select
                        name="requirement_id"
                        id="requirement_id"
                        required
                        class="w-full border-gray-300 rounded-md"
                    >

                        <option value="">
                            Select requirement
                        </option>

                        @foreach ($requirements as $requirement)

                            <option
                                value="{{ $requirement->id }}"
                                {{ old('requirement_id') == $requirement->id ? 'selected' : '' }}
                            >
                                {{ $requirement->requirement_name }}
                            </option>

                        @endforeach

                    </select>

                </div>

                <!-- File -->
                <div class="mb-6">

                    <label
                        for="file"
                        class="block text-sm font-medium text-gray-700 mb-2"
                    >
                        File
                    </label>

                    <input
                        type="file"
                        name="file"
                        id="file"
                        required
                        accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
                        class="w-full border border-gray-300 rounded-md p-2"
                    >

                    <p class="text-xs text-gray-500 mt-1">
                        Accepted formats: PDF, DOC, DOCX, JPG, JPEG, PNG. Maximum size: 10 MB.
                    </p>

                </div>

                <!-- Actions -->
                <div class="flex justify-end gap-3">

                    <a
                        href="{{ route('requirement-submissions.index') }}"
                        class="px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50"
                    >
                        Cancel
                    </a>

                    <button
                        type="submit"
                        class="px-4 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700"
                    >
                        Submit Requirement
                    </button>

                </div>

            </form>

        </main>

    </div>

</body>
</html>