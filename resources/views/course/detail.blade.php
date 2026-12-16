<x-layouts.app title="Student Details">
    <section class="space-y-5">
        <h1 class="text-2xl font-bold text-gray-900">Student Details</h1>

        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <p>
                    <span class="block text-sm text-gray-500">ID</span>
                    <span class="font-medium text-gray-900">{{ $student->id }}</span>
                </p>

                <p>
                    <span class="block text-sm text-gray-500">Name</span>
                    <span class="font-medium text-gray-900">{{ $student->name }}</span>
                </p>

                <p>
                    <span class="block text-sm text-gray-500">Email</span>
                    <span class="font-medium text-gray-900">{{ $student->email }}</span>
                </p>

                <p>
                    <span class="block text-sm text-gray-500">Phone</span>
                    <span class="font-medium text-gray-900">{{ $student->phone }}</span>
                </p>

                <p>
                    <span class="block text-sm text-gray-500">Address</span>
                    <span class="font-medium text-gray-900">{{ $student->address }}</span>
                </p>

                <p>
                    <span class="block text-sm text-gray-500">Date of Birth</span>
                    <span class="font-medium text-gray-900">{{ $student->date_of_birth?->format('d M Y') }}</span>
                </p>

                <p>
                    <span class="block text-sm text-gray-500">Age</span>
                    <span class="font-medium text-gray-900">{{ $student->age ?? 'Not available' }}</span>
                </p>
            </div>
        </div>

        <div class="flex flex-col gap-3 sm:flex-row">
            <a
                href="{{ route('students.edit', $student) }}"
                class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700"
            >
                Edit Student
            </a>

            <a
                href="{{ route('students.index') }}"
                class="inline-flex items-center justify-center rounded-md border border-gray-300 px-4 py-2 font-medium text-gray-700 hover:bg-gray-50"
            >
                Back to Students
            </a>
        </div>
    </section>
</x-layouts.app>