
<x-layouts.app title="Student Details">

    <div class="mx-auto max-w-3xl">

        {{-- Page Heading --}}
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900 sm:text-3xl">Student Details</h1>
            <p class="mt-2 text-sm text-gray-500">
                View information about this student.
            </p>
        </div>

        {{-- Student Information Card --}}
        <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm sm:p-6 lg:p-8">

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">

                <div>
                    <p class="text-sm font-medium text-gray-500">ID</p>
                    <p class="mt-1 text-base text-gray-900">{{ $student->id }}</p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500">Name</p>
                    <p class="mt-1 text-base font-semibold text-gray-900">{{ $student->name }}</p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500">Email</p>
                    <p class="mt-1 break-words text-base text-gray-900">{{ $student->email }}</p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500">Phone</p>
                    <p class="mt-1 text-base text-gray-900">{{ $student->phone }}</p>
                </div>

                <div class="sm:col-span-2">
                    <p class="text-sm font-medium text-gray-500">Address</p>
                    <p class="mt-1 break-words text-base text-gray-900">{{ $student->address }}</p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500">Date of Birth</p>
                    <p class="mt-1 text-base text-gray-900">
                        {{ $student->date_of_birth?->format('d M Y') }}
                    </p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500">Age</p>
                    <p class="mt-1 text-base text-gray-900">
                        {{ $student->age ?? 'Not available' }}
                    </p>
                </div>

            </div>

            {{-- Action Buttons --}}
            <div class="mt-8 flex flex-col gap-3 border-t border-gray-200 pt-6 sm:flex-row">

                <a href="{{ route('students.edit', $student) }}"
                   class="w-full rounded-lg bg-blue-600 px-5 py-2.5 text-center text-sm font-medium text-white transition hover:bg-blue-700 sm:w-auto">
                    Edit Student
                </a>

                <a href="{{ route('students.index') }}"
                   class="w-full rounded-lg border border-gray-300 bg-white px-5 py-2.5 text-center text-sm font-medium text-gray-700 transition hover:bg-gray-100 sm:w-auto">
                    Back to Students
                </a>

            </div>

        </div>
    </div>

</x-layouts.app>
