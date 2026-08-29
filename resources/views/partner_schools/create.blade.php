<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Partner School - TeachTrack</title>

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
                        Partner School Management
                    </p>
                </div>

                <a
                    href="{{ route('partner-schools.index') }}"
                    class="text-sm text-gray-600 hover:text-gray-900"
                >
                    Back to Partner Schools
                </a>

            </div>
        </nav>

        <!-- Main Content -->
        <main class="max-w-4xl mx-auto px-6 py-8">

            <div class="mb-8">
                <h2 class="text-2xl font-bold">
                    Add Partner School
                </h2>

                <p class="text-gray-600 mt-1">
                    Enter the information of a school participating in practice teaching.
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
                action="{{ route('partner-schools.store') }}"
                class="bg-white rounded-lg shadow-sm p-6"
            >

                @csrf

                <!-- School Name -->
                <div class="mb-6">

                    <label
                        for="school_name"
                        class="block text-sm font-medium text-gray-700 mb-2"
                    >
                        School Name
                    </label>

                    <input
                        type="text"
                        name="school_name"
                        id="school_name"
                        value="{{ old('school_name') }}"
                        required
                        maxlength="150"
                        class="w-full border-gray-300 rounded-md"
                        placeholder="Enter school name"
                    >

                </div>

                <!-- School Type -->
                <div class="mb-6">

                    <label
                        for="school_type"
                        class="block text-sm font-medium text-gray-700 mb-2"
                    >
                        School Type
                    </label>

                    <select
                        name="school_type"
                        id="school_type"
                        required
                        class="w-full border-gray-300 rounded-md"
                    >

                        <option value="">
                            Select school type
                        </option>

                        <option
                            value="public"
                            {{ old('school_type') == 'public' ? 'selected' : '' }}
                        >
                            Public
                        </option>

                        <option
                            value="private"
                            {{ old('school_type') == 'private' ? 'selected' : '' }}
                        >
                            Private
                        </option>

                    </select>

                </div>

                <!-- Address -->
                <div class="mb-6">

                    <label
                        for="address"
                        class="block text-sm font-medium text-gray-700 mb-2"
                    >
                        Address
                    </label>

                    <textarea
                        name="address"
                        id="address"
                        rows="4"
                        required
                        class="w-full border-gray-300 rounded-md"
                        placeholder="Enter complete school address"
                    >{{ old('address') }}</textarea>

                </div>

                <!-- Contact Person -->
                <div class="mb-6">

                    <label
                        for="contact_person"
                        class="block text-sm font-medium text-gray-700 mb-2"
                    >
                        Contact Person
                    </label>

                    <input
                        type="text"
                        name="contact_person"
                        id="contact_person"
                        value="{{ old('contact_person') }}"
                        maxlength="100"
                        class="w-full border-gray-300 rounded-md"
                        placeholder="School contact person"
                    >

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
                        value="{{ old('contact_number') }}"
                        maxlength="20"
                        class="w-full border-gray-300 rounded-md"
                        placeholder="e.g. 09123456789"
                    >

                </div>

                <!-- Email -->
                <div class="mb-6">

                    <label
                        for="email"
                        class="block text-sm font-medium text-gray-700 mb-2"
                    >
                        Email Address
                    </label>

                    <input
                        type="email"
                        name="email"
                        id="email"
                        value="{{ old('email') }}"
                        maxlength="100"
                        class="w-full border-gray-300 rounded-md"
                        placeholder="school@example.com"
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

                </div>

                <!-- Actions -->
                <div class="flex justify-end gap-3">

                    <a
                        href="{{ route('partner-schools.index') }}"
                        class="px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50"
                    >
                        Cancel
                    </a>

                    <button
                        type="submit"
                        class="px-4 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700"
                    >
                        Save Partner School
                    </button>

                </div>

            </form>

        </main>

    </div>

</body>
</html>