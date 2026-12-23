```blade
<x-layouts.app title="Students">

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900 sm:text-3xl">Students</h1>
        <p class="mt-2 text-sm text-gray-500">
            View and manage registered students.
        </p>
    </div>

    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">

        <a href="{{ route('students.create') }}"
           class="inline-block w-full rounded-lg bg-blue-600 px-5 py-2.5 text-center text-sm font-medium text-white transition hover:bg-blue-700 sm:w-auto">
            Create Student
        </a>

        <div class="w-full sm:w-72">
            <label for="student-search"
                   class="mb-2 block text-sm font-medium text-gray-700">
                Search Students
            </label>

            <input
                type="search"
                id="student-search"
                placeholder="Search by student name..."
                class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
            >
        </div>

    </div>

    <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white shadow-sm">

        <table class="w-full min-w-[32rem] text-left text-sm text-gray-700 sm:min-w-[44rem]">

            <thead class="bg-gray-100 text-xs uppercase text-gray-600">
                <tr>
                    <th class="hidden px-3 py-3 sm:table-cell sm:px-5 sm:py-4">ID</th>
                    <th class="px-3 py-3 sm:px-5 sm:py-4">Name</th>
                    <th class="px-3 py-3 sm:px-5 sm:py-4">Email</th>
                    <th class="hidden px-3 py-3 sm:table-cell sm:px-5 sm:py-4">Phone</th>
                    <th class="px-3 py-3 sm:px-5 sm:py-4">Actions</th>
                </tr>
            </thead>

            <tbody id="student-results" class="divide-y divide-gray-200">
            </tbody>

        </table>
    </div>

    <div class="mt-6 flex flex-wrap items-center justify-center gap-4">

        <button type="button"
                id="previous-page"
                class="rounded-lg bg-gray-200 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-300 disabled:cursor-not-allowed disabled:opacity-40 transition">
            Previous
        </button>

        <span id="page-info" class="text-sm font-medium text-gray-700">
            Page 1
        </span>

        <button type="button"
                id="next-page"
                class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-40 transition">
            Next
        </button>

    </div>

    <script>
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout;

        function escapeHTML(value) {
            return String(value ?? '').replace(/[&<>"']/g, function(char) {
                return {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                }[char];
            });
        }

        async function loadStudents(page = 1) {

            if (studentController) {
                studentController.abort();
            }

            const controller = new AbortController();
            studentController = controller;

            const search = document.querySelector('#student-search').value;

            const params = new URLSearchParams({
                search: search,
                page: page
            });

            const url = `{{ route('students.data') }}?${params.toString()}`;

            try {
                const response = await fetch(url, {
                    signal: controller.signal
                });

                if (!response.ok) {
                    throw new Error('Failed to load students.');
                }

                const data = await response.json();

                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;

                renderStudents(data.students);
                updateStudentPagination();

            } catch (error) {

                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Error loading students:', error);
            }
        }

        function renderStudents(students) {

            const studentResults = document.querySelector('#student-results');

            studentResults.innerHTML = '';

            if (students.length === 0) {
                studentResults.innerHTML = `
                    <tr>
                        <td colspan="5" class="px-5 py-8 text-center text-gray-500">
                            No students found.
                        </td>
                    </tr>
                `;
                return;
            }

            students.forEach(student => {
                studentResults.innerHTML += buildStudentRow(student);
            });
        }

        function buildStudentRow(student) {

            const csrfToken = @json(csrf_token());
            const studentId = encodeURIComponent(student.id);

            return `
                <tr class="border-b border-gray-200 transition hover:bg-gray-50">
                    <td class="hidden px-3 py-3 sm:table-cell sm:px-5 sm:py-4">${escapeHTML(student.id)}</td>
                    <td class="px-3 py-3 font-medium text-gray-900 sm:px-5 sm:py-4">${escapeHTML(student.name)}</td>
                    <td class="break-words px-3 py-3 sm:px-5 sm:py-4">${escapeHTML(student.email)}</td>
                    <td class="hidden px-3 py-3 sm:table-cell sm:px-5 sm:py-4">${escapeHTML(student.phone)}</td>

                    <td class="whitespace-nowrap px-3 py-3 sm:px-5 sm:py-4">
                        <a href="/students/${studentId}"
                           class="mr-2 font-medium text-blue-600 hover:underline">
                            View
                        </a>

                        <a href="/students/${studentId}/edit"
                           class="mr-2 font-medium text-indigo-600 hover:underline">
                            Edit
                        </a>

                        <form action="/students/${studentId}"
                              method="POST"
                              class="inline-flex"
                              onsubmit="return confirm('Are you sure you want to delete this record?')">

                            <input type="hidden" name="_token" value="${escapeHTML(csrfToken)}">
                            <input type="hidden" name="_method" value="DELETE">

                            <button type="submit"
                                    class="font-medium text-red-600 hover:underline">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            `;
        }

        function updateStudentPagination() {

            document.querySelector('#page-info').textContent =
                `Page ${currentStudentPage} of ${lastStudentPage}`;

            document.querySelector('#previous-page').disabled =
                currentStudentPage <= 1;

            document.querySelector('#next-page').disabled =
                currentStudentPage >= lastStudentPage;
        }

        document.addEventListener('DOMContentLoaded', function() {
            loadStudents(1);
        });

        document.querySelector('#next-page').addEventListener('click', function() {

            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }

        });

        document.querySelector('#previous-page').addEventListener('click', function() {

            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }

        });

        document.querySelector('#student-search').addEventListener('input', function() {

            clearTimeout(studentSearchTimeout);

            studentSearchTimeout = setTimeout(() => {
                loadStudents(1);
            }, 500);

        });

    </script>

</x-layouts.app>
```