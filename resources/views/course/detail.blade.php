
@extends('layouts.app')

@section('title', 'Course Details')

@section('content')

    <div class="mx-auto max-w-3xl">

        {{-- Page Heading --}}
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900 sm:text-3xl">Course Details</h1>
            <p class="mt-2 text-sm text-gray-500">
                View information about this course.
            </p>
        </div>

        {{-- Course Information Card --}}
        <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm sm:p-6 lg:p-8">

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">

                <div>
                    <p class="text-sm font-medium text-gray-500">ID</p>
                    <p class="mt-1 text-base text-gray-900">{{ $course->id }}</p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500">Name</p>
                    <p class="mt-1 break-words text-base font-semibold text-gray-900">{{ $course->name }}</p>
                </div>

                <div class="sm:col-span-2">
                    <p class="text-sm font-medium text-gray-500">Description</p>
                    <p class="mt-1 break-words text-base text-gray-900">{{ $course->description }}</p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500">Duration</p>
                    <p class="mt-1 text-base text-gray-900">{{ $course->duration }} weeks</p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500">Fee</p>
                    <p class="mt-1 text-base text-gray-900">{{ number_format($course->fee, 2) }}</p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500">Difficulty</p>
                    <p class="mt-1 text-base text-gray-900">{{ $course->difficulty }}</p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500">Status</p>
                    @if($course->is_active)
                        <span class="mt-1 inline-flex rounded-full bg-green-100 px-3 py-1 text-sm font-medium text-green-700">
                            Active
                        </span>
                    @else
                        <span class="mt-1 inline-flex rounded-full bg-gray-100 px-3 py-1 text-sm font-medium text-gray-700">
                            Inactive
                        </span>
                    @endif
                </div>

            </div>

            {{-- Action Buttons --}}
            <div class="mt-8 flex flex-col gap-3 border-t border-gray-200 pt-6 sm:flex-row">

                <a href="{{ route('courses.edit', $course) }}"
                   class="w-full rounded-lg bg-blue-600 px-5 py-2.5 text-center text-sm font-medium text-white transition hover:bg-blue-700 sm:w-auto">
                    Edit Course
                </a>

                <a href="{{ route('courses.index') }}"
                   class="w-full rounded-lg border border-gray-300 bg-white px-5 py-2.5 text-center text-sm font-medium text-gray-700 transition hover:bg-gray-100 sm:w-auto">
                    Back to Courses
                </a>

            </div>

        </div>
    </div>

@endsection
