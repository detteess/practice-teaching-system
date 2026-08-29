<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Requirement Details - TeachTrack</title>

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

                <div class="flex items-center gap-4">

                    <a
                        href="{{ route('requirements.index') }}"
                        class="text-sm text-gray-600 hover:text-gray-900"
                    >
                        Back to Requirements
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

            <div class="flex justify-between items-center mb-6">

                <div>
                    <h2 class="text-2xl font-bold">
                        Requirement Details
                    </h2>

                    <p class="text-gray-600 mt-1">
                        View complete requirement information.
                    </p>
                </div>

                <a
                    href="{{ route('requirements.edit', $requirement) }}"
                    class="px-4 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700"
                >
                    Edit
                </a>

            </div>

            <!-- Requirement Information -->
            <div class="bg-white rounded-lg shadow-sm p-6">

                <h3 class="text-lg font-semibold mb-6">
                    Requirement Information
                </h3>

                <div class="space-y-6">

                    <div>
                        <p class="text-sm text-gray-500">
                            Requirement Name
                        </p>

                        <p class="font-medium mt-1">
                            {{ $requirement->requirement_name }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">
                            Description
                        </p>

                        <p class="font-medium mt-1 whitespace-pre-line">
                            {{ $requirement->description ?? '—' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">
                            Status
                        </p>

                        <p class="mt-1">
                            <span class="px-3 py-1 text-sm rounded-full bg-gray-200">
                                {{ ucfirst($requirement->status) }}
                            </span>
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">
                            Created At
                        </p>

                        <p class="font-medium mt-1">
                            {{ $requirement->created_at?->format('F d, Y h:i A') ?? '—' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">
                            Last Updated
                        </p>

                        <p class="font-medium mt-1">
                            {{ $requirement->updated_at?->format('F d, Y h:i A') ?? '—' }}
                        </p>
                    </div>

                </div>

            </div>

            <!-- Actions -->
            <div class="mt-6 flex justify-between items-center">

                <a
                    href="{{ route('requirements.index') }}"
                    class="px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50"
                >
                    Back
                </a>

                <form
                    method="POST"
                    action="{{ route('requirements.destroy', $requirement) }}"
                    onsubmit="return confirm('Are you sure you want to delete this requirement?');"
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