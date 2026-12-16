<x-layouts.app title="Create Course">
    <section class="space-y-5 rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6">
        <h1 class="text-2xl font-bold text-gray-900">Create Course</h1>

        <form action="{{ route('courses.store') }}" method="POST" class="space-y-4">
            @csrf

            @include('course._form')

            <div class="flex flex-col gap-3 sm:flex-row">
                <button
                    type="submit"
                    class="inline-flex w-full cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700 sm:w-auto"
                >
                    Create Course
                </button>

                <a
                    href="{{ route('courses.index') }}"
                    class="inline-flex items-center justify-center rounded-md border border-gray-300 px-4 py-2 font-medium text-gray-700 hover:bg-gray-50"
                >
                    Cancel
                </a>
            </div>
        </form>
    </section>
</x-layouts.app>