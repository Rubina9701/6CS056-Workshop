<x-layouts.app title="Students">
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Students</h1>
            <p class="mt-1 text-sm text-gray-600">Browse and manage students.</p>
        </div>

        <a
            href="{{ route('students.create') }}"
            class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700"
        >
            Add Student
        </a>
    </div>

    <section class="space-y-4 rounded-xl border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
        <div>
            <label for="student-search" class="mb-1 block text-sm font-medium text-gray-700">
                Search Students
            </label>

            <input
                type="search"
                id="student-search"
                placeholder="Search students..."
                class="block w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
            >
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[600px] border-collapse text-left text-sm">
                <thead class="bg-gray-100 text-xs uppercase tracking-wide text-gray-600">
                    <tr>
                        <th class="px-4 py-3 font-semibold">ID</th>
                        <th class="px-4 py-3 font-semibold">Name</th>
                        <th class="px-4 py-3 font-semibold">Email</th>
                        <th class="px-4 py-3 font-semibold">Phone</th>
                        <th class="px-4 py-3 font-semibold">Actions</th>
                    </tr>
                </thead>

                <tbody id="student-table-body">
                    {{-- JavaScript inserts student rows here. --}}
                </tbody>
            </table>
        </div>

        <div id="student-pagination" class="flex items-center justify-between gap-3">
            <button
                type="button"
                id="student-previous"
                disabled
                class="rounded-md border border-gray-300 px-3 py-2 text-sm hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50"
            >
                Previous
            </button>

            <span id="student-page" class="text-sm text-gray-600">Page 1</span>

            <button
                type="button"
                id="student-next"
                disabled
                class="rounded-md border border-gray-300 px-3 py-2 text-sm hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50"
            >
                Next
            </button>
        </div>
    </section>

    <script>
        // Pagination variables
        let currentStudentPage = 1;
        let lastStudentPage = 1;

        // AbortController variable
        let studentController = null;

        // Search debounce variable
        let searchTimeout = null;

        // Load students from Laravel
        async function loadStudents(page = 1) {
            const search = document.querySelector('#student-search').value;

            const params = new URLSearchParams({
                search: search,
                page: page
            });

            const url = `{{ route('students.data') }}?${params}`;

            // Cancel the previous request
            if (studentController) {
                studentController.abort();
            }

            // Create a new AbortController
            studentController = new AbortController();

            try {
                const response = await fetch(url, {
                    signal: studentController.signal
                });

                if (!response.ok) {
                    throw new Error('Failed to load students.');
                }

                const data = await response.json();

                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;

                renderStudents(data);

                updateStudentPagination(
                    currentStudentPage,
                    lastStudentPage
                );
            } catch (error) {
                // Ignore requests cancelled by AbortController
                if (error.name === 'AbortError') {
                    console.log('Previous request cancelled.');
                } else {
                    console.error(error);
                }
            }
        }

        // Display students in the table
        function renderStudents(data) {
            let studentTableRows = '';

            if (data.students.length === 0) {
                studentTableRows = `
                    <tr>
                        <td colspan="5" class="px-4 py-3 text-gray-500">
                            No students found.
                        </td>
                    </tr>
                `;
            } else {
                data.students.forEach(student => {
                    studentTableRows += `
                        <tr class="hover:bg-gray-50">
                            <td class="border-b border-gray-100 px-4 py-3">${student.id}</td>
                            <td class="border-b border-gray-100 px-4 py-3">${student.name}</td>
                            <td class="border-b border-gray-100 px-4 py-3">${student.email}</td>
                            <td class="border-b border-gray-100 px-4 py-3">${student.phone}</td>
                            <td class="border-b border-gray-100 px-4 py-3 whitespace-nowrap">
                                <a
                                    class="text-blue-700 hover:underline"
                                    href="/students/${student.id}"
                                >View</a>

                                <a
                                    class="ml-3 text-blue-700 hover:underline"
                                    href="/students/${student.id}/edit"
                                >Edit</a>
                            </td>
                        </tr>
                    `;
                });
            }

            document.querySelector('#student-table-body').innerHTML = studentTableRows;
        }

        // Update pagination buttons
        function updateStudentPagination(currentStudentPage, lastStudentPage) {
            const previousButton = document.querySelector('#student-previous');
            const nextButton = document.querySelector('#student-next');
            const pageLabel = document.querySelector('#student-page');

            previousButton.disabled = currentStudentPage === 1;
            nextButton.disabled = currentStudentPage === lastStudentPage;
            pageLabel.textContent = `Page ${currentStudentPage}`;
        }

        // Load the first page when the page opens
        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);
        });

        // Next button
        document.querySelector('#student-next').addEventListener('click', function () {
            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }
        });

        // Previous button
        document.querySelector('#student-previous').addEventListener('click', function () {
            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }
        });

        // Search with debouncing
        document.querySelector('#student-search').addEventListener('input', function () {
            clearTimeout(searchTimeout);

            searchTimeout = setTimeout(function () {
                loadStudents(1);
            }, 300);
        });
    </script>
</x-layouts.app>