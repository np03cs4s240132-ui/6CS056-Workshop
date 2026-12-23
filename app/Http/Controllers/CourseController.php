<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    public function index(Request $request)
{
    $courses = $request->user()->role === 'admin'
        ? Course::latest()->get()
        : $request->user()->courses()->latest()->get();

    return view('course.list', ['courses' => $courses]);
}

public function search(Request $request)
{
    // Get the search term
    $search = $request->input('search', '');

    // Validate the search term
    $request->validate([
        'search' => 'nullable|string|max:255',
    ]);

    // Build the query based on the user's role
    $query = $request->user()->role === 'admin'
        ? Course::query()
        : $request->user()->courses();

    // Search courses by name
    $courses = $query
        ->where('name', 'like', "%{$search}%")
        ->latest()
        ->get();

    // Return matching courses as JSON
    return response()->json($courses);
}
    public function create()
    {
        return view('course.create');
    }

    public function store(Request $request)
{
    $course = $request->user()->courses()->create(
        $request->validate($this->rules())
    );

    return redirect()
        ->route('courses.index')
        ->with('success', "Course {$course->name} created successfully!");
}
    public function show(Course $course)
{
    Gate::authorize('manage-course', $course);

    return view('course.detail', ['course' => $course]);
}

    public function edit(Course $course)
{
    Gate::authorize('manage-course', $course);

    return view('course.edit', ['course' => $course]);
}

    public function update(Request $request, Course $course)
{
    Gate::authorize('manage-course', $course);

    $course->update($request->validate($this->rules()));

    return redirect()
        ->route('courses.show', $course)
        ->with('success', 'Course updated successfully!');
}
    public function destroy(Course $course)
{
    Gate::authorize('manage-course', $course);

    $course->delete();

    return redirect()
        ->route('courses.index')
        ->with('success', 'Course deleted successfully!');
}

    private function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'duration' => 'required|integer|min:1',
            'fee' => 'required|numeric|min:0',
            'difficulty' => ['required', Rule::in(['Easy', 'Medium', 'Hard'])],
            'is_active' => 'boolean',
        ];
    }
}