<x-layouts.app title="Courses">
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Courses</h1>
            <p class="mt-1 text-sm text-gray-600">Browse and manage courses.</p>
        </div>

        <a
            href="{{ route('courses.create') }}"
            class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700"
        >
            Add Course
        </a>
    </div>

    <section class="space-y-4 rounded-xl border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
        <div>
            <label for="course-search" class="mb-1 block text-sm font-medium text-gray-700">
                Search Courses
            </label>

            <input
                type="search"
                id="course-search"
                placeholder="Search by course name..."
                class="block w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
            >
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[600px] border-collapse text-left text-sm">
                <thead class="bg-gray-100 text-xs uppercase tracking-wide text-gray-600">
                    <tr>
                        <th class="px-4 py-3 font-semibold">ID</th>
                        <th class="px-4 py-3 font-semibold">Name</th>
                        <th class="px-4 py-3 font-semibold">Duration</th>
                        <th class="px-4 py-3 font-semibold">Fee</th>
                        <th class="px-4 py-3 font-semibold">Difficulty</th>
                        <th class="px-4 py-3 font-semibold">Active</th>
                        <th class="px-4 py-3 font-semibold">Actions</th>
                    </tr>
                </thead>

                <tbody id="course-results">
                    @forelse ($courses as $course)
                        <tr class="hover:bg-gray-50">
                            <td class="border-b border-gray-100 px-4 py-3">{{ $course->id }}</td>
                            <td class="border-b border-gray-100 px-4 py-3">{{ $course->name }}</td>
                            <td class="border-b border-gray-100 px-4 py-3">{{ $course->duration }} weeks</td>
                            <td class="border-b border-gray-100 px-4 py-3">{{ number_format((float) $course->fee, 2) }}</td>
                            <td class="border-b border-gray-100 px-4 py-3">{{ $course->difficulty }}</td>
                            <td class="border-b border-gray-100 px-4 py-3">{{ $course->is_active ? 'Yes' : 'No' }}</td>
                            <td class="whitespace-nowrap border-b border-gray-100 px-4 py-3">
                                <a
                                    href="{{ route('courses.show', $course) }}"
                                    class="text-blue-700 hover:underline"
                                >View</a>

                                <a
                                    href="{{ route('courses.edit', $course) }}"
                                    class="ml-3 text-blue-700 hover:underline"
                                >Edit</a>

                                <span class="ml-3 inline-block">
                                    <x-delete-form :action="route('courses.destroy', $course)" />
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-3 text-gray-500">
                                No courses found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');

        let searchTimeout;

        async function searchCourses(search) {
            try {
                const params = new URLSearchParams({
                    search: search
                });

                const response = await fetch(
                    `{{ route('courses.search') }}?${params}`
                );

                if (!response.ok) {
                    throw new Error('Failed to search courses.');
                }

                const courses = await response.json();

                courseResults.innerHTML = '';

                if (courses.length === 0) {
                    courseResults.innerHTML = `
                        <tr>
                            <td colspan="7" class="px-4 py-3 text-gray-500">
                                No courses found.
                            </td>
                        </tr>
                    `;
                    return;
                }

                courses.forEach(course => {
                    courseResults.innerHTML += buildTableRow(course);
                });
            } catch (error) {
                console.error(error);

                courseResults.innerHTML = `
                    <tr>
                        <td colspan="7" class="px-4 py-3 text-red-600">
                            Unable to load courses.
                        </td>
                    </tr>
                `;
            }
        }

        function buildTableRow(course) {
            const csrfToken = document.querySelector(
                'meta[name="csrf-token"]'
            )?.getAttribute('content');

            return `
                <tr class="hover:bg-gray-50">
                    <td class="border-b border-gray-100 px-4 py-3">${course.id}</td>
                    <td class="border-b border-gray-100 px-4 py-3">${course.name}</td>
                    <td class="border-b border-gray-100 px-4 py-3">${course.duration} weeks</td>
                    <td class="border-b border-gray-100 px-4 py-3">${Number(course.fee).toFixed(2)}</td>
                    <td class="border-b border-gray-100 px-4 py-3">${course.difficulty}</td>
                    <td class="border-b border-gray-100 px-4 py-3">${course.is_active ? 'Yes' : 'No'}</td>
                    <td class="whitespace-nowrap border-b border-gray-100 px-4 py-3">
                        <a class="text-blue-700 hover:underline" href="/courses/${course.id}">View</a>
                        <a class="ml-3 text-blue-700 hover:underline" href="/courses/${course.id}/edit">Edit</a>

                        <form
                            action="/courses/${course.id}"
                            method="POST"
                            class="ml-3 inline"
                            onsubmit="return confirm('Are you sure you want to delete this course?')"
                        >
                            <input type="hidden" name="_token" value="${csrfToken}">
                            <input type="hidden" name="_method" value="DELETE">
                            <button
                                type="submit"
                                class="cursor-pointer rounded-md bg-red-600 px-3 py-2 text-sm font-medium text-white hover:bg-red-700"
                            >Delete</button>
                        </form>
                    </td>
                </tr>
            `;
        }

        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);

            searchTimeout = setTimeout(() => {
                searchCourses(this.value);
            }, 300);
        });
    </script>
</x-layouts.app>