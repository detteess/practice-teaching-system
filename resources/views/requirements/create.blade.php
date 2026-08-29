<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Requirement - TeachTrack</title>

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
                        Requirements Management
                    </p>
                </div>

                <a
                    href="{{ route('requirements.index') }}"
                    class="text-sm text-gray-600 hover:text-gray-900"
                >
                    Back to Requirements
                </a>

            </div>
        </nav>

        <!-- Main Content -->
        <main class="max-w-3xl mx-auto px-6 py-8">

            <div class="mb-8">

                <h2 class="text-2xl font-bold">
                    Add Requirement
                </h2>

                <p class="text-gray-600 mt-1">
                    Create a requirement that student teachers must submit.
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
                action="{{ route('requirements.store') }}"
                class="bg-white rounded-lg shadow-sm p-6"
            >

                @csrf

                <!-- Requirement Name -->
                <div class="mb-6">

                    <label
                        for="requirement_name"
                        class="block text-sm font-medium text-gray-700 mb-2"
                    >
                        Requirement Name
                    </label>

                    <input
                        type="text"
                        name="requirement_name"
                        id="requirement_name"
                        value="{{ old('requirement_name') }}"
                        required
                        maxlength="150"
                        class="w-full border-gray-300 rounded-md"
                        placeholder="Enter requirement name"
                    >

                </div>

                <!-- Description -->
                <div class="mb-6">

                    <label
                        for="description"
                        class="block text-sm font-medium text-gray-700 mb-2"
                    >
                        Description
                    </label>

                    <textarea
                        name="description"
                        id="description"
                        rows="5"
                        class="w-full border-gray-300 rounded-md"
                        placeholder="Enter a description or submission instructions"
                    >{{ old('description') }}</textarea>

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
                            {{ old('status', 'active') == 'active' ? 'selected' : '' }}
                        >
                            Active
                        </option>

                        <option
                            value="inactive"
                            {{ old('status') == 'inactive' ? 'selected' : '' }}
                        >
                            Inactive
                        </option>

                    </select>

                    <p class="text-xs text-gray-500 mt-1">
                        Inactive requirements will not be treated as currently active requirements.
                    </p>

                </div>

                <!-- Actions -->
                <div class="flex justify-end gap-3">

                    <a
                        href="{{ route('requirements.index') }}"
                        class="px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50"
                    >
                        Cancel
                    </a>

                    <button
                        type="submit"
                        class="px-4 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700"
                    >
                        Save Requirement
                    </button>

                </div>

            </form>

        </main>

    </div>

</body>
</html>