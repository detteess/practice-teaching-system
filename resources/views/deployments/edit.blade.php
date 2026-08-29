<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Deployment - TeachTrack</title>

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
                        Edit Deployment
                    </p>
                </div>

                <div class="flex items-center gap-4">

                    <a
                        href="{{ route('deployments.index') }}"
                        class="text-sm text-gray-600 hover:text-gray-900"
                    >
                        Deployments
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
        <main class="max-w-3xl mx-auto px-6 py-8">

            <div class="mb-8">

                <h2 class="text-2xl font-bold">
                    Edit Deployment
                </h2>

                <p class="text-gray-600 mt-1">
                    Update the practice-teaching assignment.
                </p>

            </div>


            @if ($errors->any())

                <div class="mb-6 p-4 bg-red-100 text-red-800 rounded-md">

                    <p class="font-semibold mb-2">
                        Please correct the following:
                    </p>

                    <ul class="list-disc list-inside">

                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach

                    </ul>

                </div>

            @endif


            <div class="bg-white rounded-lg shadow-sm p-6">

                <form
                    method="POST"
                    action="{{ route('deployments.update', $deployment) }}"
                >

                    @csrf
                    @method('PUT')


                    <!-- Student Teacher -->
                    <div class="mb-6">

                        <label
                            for="student_teacher_id"
                            class="block text-sm font-medium text-gray-700 mb-2"
                        >
                            Student Teacher
                        </label>

                        <select
                            id="student_teacher_id"
                            name="student_teacher_id"
                            required
                            class="w-full border border-gray-300 rounded-md px-4 py-3 bg-white"
                        >

                            <option value="">
                                Select Student Teacher
                            </option>

                            @foreach ($studentTeachers as $studentTeacher)

                                <option
                                    value="{{ $studentTeacher->id }}"
                                    {{ old('student_teacher_id', $deployment->student_teacher_id) == $studentTeacher->id ? 'selected' : '' }}
                                >
                                    {{ $studentTeacher->last_name }},
                                    {{ $studentTeacher->first_name }}
                                    {{ $studentTeacher->middle_name }}
                                    — {{ $studentTeacher->student_number }}
                                </option>

                            @endforeach

                        </select>

                    </div>


                    <!-- Partner School -->
                    <div class="mb-6">

                        <label
                            for="partner_school_id"
                            class="block text-sm font-medium text-gray-700 mb-2"
                        >
                            Partner School
                        </label>

                        <select
                            id="partner_school_id"
                            name="partner_school_id"
                            required
                            class="w-full border border-gray-300 rounded-md px-4 py-3 bg-white"
                        >

                            <option value="">
                                Select Partner School
                            </option>

                            @foreach ($partnerSchools as $partnerSchool)

                                <option
                                    value="{{ $partnerSchool->id }}"
                                    {{ old('partner_school_id', $deployment->partner_school_id) == $partnerSchool->id ? 'selected' : '' }}
                                >
                                    {{ $partnerSchool->school_name }}
                                </option>

                            @endforeach

                        </select>

                    </div>


                    <!-- Teacher -->
                    <div class="mb-6">

                        <label
                            for="teacher_id"
                            class="block text-sm font-medium text-gray-700 mb-2"
                        >
                            Assigned Teacher
                        </label>

                        <select
                            id="teacher_id"
                            name="teacher_id"
                            required
                            class="w-full border border-gray-300 rounded-md px-4 py-3 bg-white"
                        >

                            <option value="">
                                Select Teacher
                            </option>

                            @foreach ($teachers as $teacher)

                                <option
                                    value="{{ $teacher->id }}"
                                    {{ old('teacher_id', $deployment->teacher_id) == $teacher->id ? 'selected' : '' }}
                                >
                                    {{ $teacher->last_name }},
                                    {{ $teacher->first_name }}
                                    {{ $teacher->middle_name }}
                                    — {{ $teacher->teacher_type }}
                                </option>

                            @endforeach

                        </select>

                    </div>


                    <!-- Deployment Date -->
                    <div class="mb-6">

                        <label
                            for="deployment_date"
                            class="block text-sm font-medium text-gray-700 mb-2"
                        >
                            Deployment Date
                        </label>

                        <input
                            type="date"
                            id="deployment_date"
                            name="deployment_date"
                            value="{{ old('deployment_date', optional($deployment->deployment_date)->format('Y-m-d')) }}"
                            required
                            class="w-full border border-gray-300 rounded-md px-4 py-3"
                        >

                    </div>


                    <!-- End Date -->
                    <div class="mb-6">

                        <label
                            for="end_date"
                            class="block text-sm font-medium text-gray-700 mb-2"
                        >
                            End Date
                        </label>

                        <input
                            type="date"
                            id="end_date"
                            name="end_date"
                            value="{{ old('end_date', optional($deployment->end_date)->format('Y-m-d')) }}"
                            class="w-full border border-gray-300 rounded-md px-4 py-3"
                        >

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
                            id="status"
                            name="status"
                            required
                            class="w-full border border-gray-300 rounded-md px-4 py-3 bg-white"
                        >

                            <option
                                value="pending"
                                {{ old('status', $deployment->status) === 'pending' ? 'selected' : '' }}
                            >
                                Pending
                            </option>

                            <option
                                value="active"
                                {{ old('status', $deployment->status) === 'active' ? 'selected' : '' }}
                            >
                                Active
                            </option>

                            <option
                                value="completed"
                                {{ old('status', $deployment->status) === 'completed' ? 'selected' : '' }}
                            >
                                Completed
                            </option>

                            <option
                                value="cancelled"
                                {{ old('status', $deployment->status) === 'cancelled' ? 'selected' : '' }}
                            >
                                Cancelled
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
                            id="remarks"
                            name="remarks"
                            rows="4"
                            class="w-full border border-gray-300 rounded-md px-4 py-3"
                        >{{ old('remarks', $deployment->remarks) }}</textarea>

                    </div>


                    <!-- Buttons -->
                    <div class="flex justify-end gap-3">

                        <a
                            href="{{ route('deployments.show', $deployment) }}"
                            class="px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50"
                        >
                            Cancel
                        </a>

                        <button
                            type="submit"
                            class="px-5 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700"
                        >
                            Update Deployment
                        </button>

                    </div>

                </form>

            </div>

        </main>

    </div>

</body>
</html>