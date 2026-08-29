<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Review Submission - TeachTrack</title>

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
                        Requirement Submission Review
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
                    Review Requirement Submission
                </h2>

                <p class="text-gray-600 mt-1">
                    Update the submission status and provide reviewer remarks.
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

            <!-- Existing Submission -->
            <div class="bg-white rounded-lg shadow-sm p-6 mb-6">

                <h3 class="text-lg font-semibold mb-6">
                    Submission Information
                </h3>

                <div class="space-y-5">

                    <div>
                        <p class="text-sm text-gray-500">
                            Student Teacher
                        </p>

                        <p class="font-medium mt-1">
                            {{ $requirementSubmission->studentTeacher?->first_name }}
                            {{ $requirementSubmission->studentTeacher?->middle_name }}
                            {{ $requirementSubmission->studentTeacher?->last_name }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">
                            Student Number
                        </p>

                        <p class="font-medium mt-1">
                            {{ $requirementSubmission->studentTeacher?->student_number ?? '—' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">
                            Requirement
                        </p>

                        <p class="font-medium mt-1">
                            {{ $requirementSubmission->requirement?->requirement_name ?? '—' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">
                            Submitted File
                        </p>

                        @if ($requirementSubmission->file_path)

                            <a
                                href="{{ asset('storage/' . $requirementSubmission->file_path) }}"
                                target="_blank"
                                class="inline-block mt-2 px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50"
                            >
                                View Submitted File
                            </a>

                        @else

                            <p class="mt-1">
                                No file attached.
                            </p>

                        @endif

                    </div>

                </div>

            </div>

            <!-- Review Form -->
            <form
                method="POST"
                action="{{ route('requirement-submissions.update', $requirementSubmission) }}"
                class="bg-white rounded-lg shadow-sm p-6"
            >

                @csrf
                @method('PUT')

                <!-- Status -->
                <div class="mb-6">

                    <label
                        for="status"
                        class="block text-sm font-medium text-gray-700 mb-2"
                    >
                        Submission Status
                    </label>

                    <select
                        name="status"
                        id="status"
                        required
                        class="w-full border-gray-300 rounded-md"
                    >

                        <option
                            value="pending"
                            {{ old('status', $requirementSubmission->status) === 'pending' ? 'selected' : '' }}
                        >
                            Pending
                        </option>

                        <option
                            value="submitted"
                            {{ old('status', $requirementSubmission->status) === 'submitted' ? 'selected' : '' }}
                        >
                            Submitted
                        </option>

                        <option
                            value="approved"
                            {{ old('status', $requirementSubmission->status) === 'approved' ? 'selected' : '' }}
                        >
                            Approved
                        </option>

                        <option
                            value="rejected"
                            {{ old('status', $requirementSubmission->status) === 'rejected' ? 'selected' : '' }}
                        >
                            Rejected
                        </option>

                    </select>

                </div>

                <!-- Remarks -->
                <div class="mb-6">

                    <label
                        for="remarks"
                        class="block text-sm font-medium text-gray-700 mb-2"
                    >
                        Remarks
                    </label>

                    <textarea
                        name="remarks"
                        id="remarks"
                        rows="5"
                        class="w-full border-gray-300 rounded-md"
                        placeholder="Enter reviewer remarks"
                    >{{ old('remarks', $requirementSubmission->remarks) }}</textarea>

                </div>

                <!-- Actions -->
                <div class="flex justify-end gap-3">

                    <a
                        href="{{ route('requirement-submissions.show', $requirementSubmission) }}"
                        class="px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50"
                    >
                        Cancel
                    </a>

                    <button
                        type="submit"
                        class="px-4 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700"
                    >
                        Update Submission
                    </button>

                </div>

            </form>

        </main>

    </div>

</body>
</html>