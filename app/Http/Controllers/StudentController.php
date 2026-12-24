<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function index(): View
    {
        $students = Student::withCount('courses')->orderBy('name')->get();

        return view('students.index', compact('students'));
    }

    public function create(): View
    {
        return view('students.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:students,email',
        ]);

        Student::create($validated);

        return redirect()->route('students.index')->with('success', 'Student added.');
    }

    public function show(Student $student): View
    {
        $student->load('courses');
        $availableCourses = Course::whereNotIn('id', $student->courses->pluck('id'))->orderBy('name')->get();

        return view('students.show', compact('student', 'availableCourses'));
    }

    public function edit(Student $student): View
    {
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:students,email,'.$student->id,
        ]);

        $student->update($validated);

        return redirect()->route('students.index')->with('success', 'Student updated.');
    }

    public function destroy(Student $student): RedirectResponse
    {
        $student->delete();

        return redirect()->route('students.index')->with('success', 'Student deleted.');
    }

    public function attachCourses(Request $request, Student $student): RedirectResponse
    {
        $validated = $request->validate([
            'course_ids' => 'required|array|min:1',
            'course_ids.*' => 'required|exists:courses,id',
        ]);

        $student->courses()->attach($validated['course_ids']);

        return redirect()->route('students.show', $student)->with('success', 'Selected courses attached to student.');
    }

    public function detachCourse(Student $student, Course $course): RedirectResponse
    {
        $student->courses()->detach($course->id);

        return redirect()->route('students.show', $student)->with('success', 'Course detached from student.');
    }
}
