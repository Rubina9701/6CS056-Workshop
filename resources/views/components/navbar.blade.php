<nav class="bg-gray-900 text-white">
    <div class="mx-auto flex w-full max-w-7xl flex-col gap-4 px-4 py-4 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
        <a href="{{ url('/') }}" class="text-lg font-bold tracking-wide">
            Training Institute
        </a>

        <div class="flex flex-wrap gap-2">
            <a
                href="{{ route('students.index') }}"
                class="rounded px-3 py-2 hover:bg-gray-700 {{ request()->routeIs('students.*') ? 'bg-gray-700' : '' }}"
            >
                Students
            </a>

            <a
                href="{{ route('courses.index') }}"
                class="rounded px-3 py-2 hover:bg-gray-700 {{ request()->routeIs('courses.*') ? 'bg-gray-700' : '' }}"
            >
                Courses
            </a>
        </div>
    </div>
</nav>