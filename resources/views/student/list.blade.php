
<x-layouts.app title="Students">

    <h1>Students</h1>

    <a href="{{ route('students.create') }}" class="btn">
        Create Student
    </a>

    <!-- Search Students -->
    <div class="form-group">
        <label for="student-search">Search Students</label>

        <input
            type="search"
            id="student-search"
            placeholder="Search students..."
        >
    </div>

    <!-- Students Table -->
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="student-table-body">
            {{-- Students will be loaded using Fetch API --}}
        </tbody>
    </table>

    <!-- Pagination Controls -->
    <div id="student-pagination">

        <button
            type="button"
            id="student-previous"
            disabled
        >
            Previous
        </button>

        <span id="student-page">Page 1</span>

        <button
            type="button"
            id="student-next"
            disabled
        >
            Next
        </button>

    </div>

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

            const search = document.querySelector(
                '#student-search'
            ).value;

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
                        <td colspan="5">No students found.</td>
                    </tr>
                `;

            } else {

                data.students.forEach(student => {

                    studentTableRows += `
                        <tr>
                            <td>${student.id}</td>
                            <td>${student.name}</td>
                            <td>${student.email}</td>
                            <td>${student.phone}</td>

                            <td>
                                <a href="/students/${student.id}">
                                    View
                                </a>

                                <a href="/students/${student.id}/edit">
                                    Edit
                                </a>
                            </td>
                        </tr>
                    `;

                });

            }

            document.querySelector(
                '#student-table-body'
            ).innerHTML = studentTableRows;
        }

        // Update pagination buttons
        function updateStudentPagination(
            currentStudentPage,
            lastStudentPage
        ) {

            const previousButton = document.querySelector(
                '#student-previous'
            );

            const nextButton = document.querySelector(
                '#student-next'
            );

            const pageLabel = document.querySelector(
                '#student-page'
            );

            previousButton.disabled = currentStudentPage === 1;

            nextButton.disabled = currentStudentPage === lastStudentPage;

            pageLabel.textContent = `Page ${currentStudentPage}`;
        }

        // Load the first page when the page opens
        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);
        });

        // Next button
        document
            .querySelector('#student-next')
            .addEventListener('click', function () {

                if (currentStudentPage < lastStudentPage) {
                    loadStudents(currentStudentPage + 1);
                }

            });

        // Previous button
        document
            .querySelector('#student-previous')
            .addEventListener('click', function () {

                if (currentStudentPage > 1) {
                    loadStudents(currentStudentPage - 1);
                }

            });

        // Search with Debouncing
        document
            .querySelector('#student-search')
            .addEventListener('input', function () {

                clearTimeout(searchTimeout);

                searchTimeout = setTimeout(function () {
                    loadStudents(1);
                }, 300);

            });

    </script>

</x-layouts.app>
