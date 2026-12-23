
@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')

    <div class="mx-auto max-w-2xl">

        {{-- Page Heading --}}
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900 sm:text-3xl">Edit Course</h1>
            <p class="mt-2 text-sm text-gray-500">
                Update the information for this course.
            </p>
        </div>

        {{-- Edit Form Card --}}
        <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm sm:p-6 lg:p-8">

            <form action="{{ route('courses.update', $course) }}" method="POST">
                @csrf
                @method('PUT')

                @include('course._form')

                <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-center">

                    <button type="submit"
                            class="w-full rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700 sm:w-auto">
                        Update Course
                    </button>

                    <a href="{{ route('courses.show', $course) }}"
                       class="w-full rounded-lg border border-gray-300 bg-white px-5 py-2.5 text-center text-sm font-medium text-gray-700 transition hover:bg-gray-100 sm:w-auto">
                        Cancel
                    </a>

                </div>

            </form>

        </div>
    </div>

@endsection
