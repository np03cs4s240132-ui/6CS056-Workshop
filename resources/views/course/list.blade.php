```blade
@extends('layouts.app')

@section('title', 'Courses')

@section('content')

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900 sm:text-3xl">Courses</h1>
        <p class="mt-2 text-sm text-gray-500">
            View and manage all available courses.
        </p>
    </div>

    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">

        <a href="{{ route('courses.create') }}"
           class="inline-block w-full rounded-lg bg-blue-600 px-5 py-2.5 text-center text-sm font-medium text-white transition hover:bg-blue-700 sm:w-auto">
            Create Course
        </a>

        <div class="w-full sm:w-72">
            <label for="course-search"
                   class="mb-2 block text-sm font-medium text-gray-700">
                Search Courses
            </label>

            <input
                type="search"
                id="course-search"
                placeholder="Search by course name..."
                class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
            >
        </div>

    </div>

    <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white shadow-sm">

        <table class="w-full min-w-[36rem] text-left text-sm text-gray-700 sm:min-w-[48rem]">

            <thead class="bg-gray-100 text-xs uppercase text-gray-600">
                <tr>
                    <th class="hidden px-3 py-3 md:table-cell sm:px-5 sm:py-4">ID</th>
                    <th class="px-3 py-3 sm:px-5 sm:py-4">Name</th>
                    <th class="px-3 py-3 sm:px-5 sm:py-4">Duration</th>
                    <th class="px-3 py-3 sm:px-5 sm:py-4">Fee</th>
                    <th class="hidden px-3 py-3 md:table-cell sm:px-5 sm:py-4">Difficulty</th>
                    <th class="hidden px-3 py-3 md:table-cell sm:px-5 sm:py-4">Active</th>
                    <th class="px-3 py-3 sm:px-5 sm:py-4">Actions</th>
                </tr>
            </thead>

            <tbody id="course-results" class="divide-y divide-gray-200">

                @forelse($courses as $course)
                    <tr class="hover:bg-gray-50 transition">

                        <td class="hidden px-3 py-3 md:table-cell sm:px-5 sm:py-4">{{ $course->id }}</td>
                        <td class="break-words px-3 py-3 font-medium text-gray-900 sm:px-5 sm:py-4">{{ $course->name }}</td>
                        <td class="px-3 py-3 sm:px-5 sm:py-4">{{ $course->duration }} weeks</td>
                        <td class="px-3 py-3 sm:px-5 sm:py-4">{{ number_format($course->fee, 2) }}</td>
                        <td class="hidden px-3 py-3 md:table-cell sm:px-5 sm:py-4">{{ $course->difficulty }}</td>
                        <td class="hidden px-3 py-3 md:table-cell sm:px-5 sm:py-4">{{ $course->is_active ? 'Yes' : 'No' }}</td>

                        <td class="whitespace-nowrap px-3 py-3 sm:px-5 sm:py-4">
                            <a href="{{ route('courses.show', $course) }}"
                               class="mr-2 font-medium text-blue-600 hover:underline">
                                View
                            </a>

                            <a href="{{ route('courses.edit', $course) }}"
                               class="mr-2 font-medium text-indigo-600 hover:underline">
                                Edit
                            </a>

                            <x-delete-form :action="route('courses.destroy', $course)" />
                        </td>

                    </tr>

                @empty
                    <tr>
                        <td colspan="7" class="px-5 py-8 text-center text-gray-500">
                            No courses found.
                        </td>
                    </tr>
                @endforelse

            </tbody>
        </table>
    </div>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');

        let searchTimeout;
        let courseController = null;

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

        async function searchCourses(search) {

            if (courseController) {
                courseController.abort();
            }

            const controller = new AbortController();
            courseController = controller;

            const params = new URLSearchParams({
                search: search
            });

            const url = `{{ route('courses.search') }}?${params.toString()}`;

            try {
                const response = await fetch(url, {
                    signal: controller.signal
                });

                if (!response.ok) {
                    throw new Error('Something went wrong while fetching courses.');
                }

                const courses = await response.json();

                courseResults.innerHTML = '';

                if (courses.length === 0) {
                    courseResults.innerHTML = `
                        <tr>
                            <td colspan="7" class="px-5 py-8 text-center text-gray-500">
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

                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Error searching courses:', error);
            }
        }

        searchInput.addEventListener('input', function() {

            clearTimeout(searchTimeout);

            searchTimeout = setTimeout(() => {
                searchCourses(this.value);
            }, 500);

        });

        function buildTableRow(course) {

            const csrfToken = @json(csrf_token());

            return `
                <tr class="border-b border-gray-200 transition hover:bg-gray-50">
                    <td class="hidden px-3 py-3 md:table-cell sm:px-5 sm:py-4">${escapeHTML(course.id)}</td>
                    <td class="break-words px-3 py-3 font-medium text-gray-900 sm:px-5 sm:py-4">${escapeHTML(course.name)}</td>
                    <td class="px-3 py-3 sm:px-5 sm:py-4">${escapeHTML(course.duration)} weeks</td>
                    <td class="px-3 py-3 sm:px-5 sm:py-4">Rs. ${Number(course.fee).toFixed(2)}</td>
                    <td class="hidden px-3 py-3 md:table-cell sm:px-5 sm:py-4">${escapeHTML(course.difficulty)}</td>
                    <td class="hidden px-3 py-3 md:table-cell sm:px-5 sm:py-4">${course.is_active ? 'Yes' : 'No'}</td>

                    <td class="whitespace-nowrap px-3 py-3 sm:px-5 sm:py-4">
                        <a href="/courses/${encodeURIComponent(course.id)}" class="mr-2 font-medium text-blue-600 hover:underline">View</a>
                        <a href="/courses/${encodeURIComponent(course.id)}/edit" class="mr-2 font-medium text-indigo-600 hover:underline">Edit</a>

                        <form action="/courses/${encodeURIComponent(course.id)}"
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
    </script>

@endsection
```