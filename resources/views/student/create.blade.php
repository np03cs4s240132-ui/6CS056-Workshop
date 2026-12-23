
<x-layouts.app title="Create Student">

    <div class="mx-auto max-w-2xl">

        {{-- Page Heading --}}
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900 sm:text-3xl">Create Student</h1>
            <p class="mt-2 text-sm text-gray-500">
                Enter the details below to register a new student.
            </p>
        </div>

        {{-- Student Form Card --}}
        <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm sm:p-6 lg:p-8">

            <form action="{{ route('students.store') }}" method="POST">
                @csrf

                <x-students.form :student="new \App\Models\Student()" />

                <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-center">

                    <button type="submit"
                            class="w-full rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700 sm:w-auto">
                        Create Student
                    </button>

                    <a href="{{ route('students.index') }}"
                       class="w-full rounded-lg border border-gray-300 bg-white px-5 py-2.5 text-center text-sm font-medium text-gray-700 transition hover:bg-gray-100 sm:w-auto">
                        Cancel
                    </a>

                </div>
            </form>

        </div>
    </div>

</x-layouts.app>
