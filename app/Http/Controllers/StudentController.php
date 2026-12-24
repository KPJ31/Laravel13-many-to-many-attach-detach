<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::withCount('courses')->orderBy('name')->get();

        return view('students.index', compact('students'));
    }

    public function create()
    {
        $courses = Course::orderBy('name')->get();

        return view('students.create', compact('courses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:students,email',
            'course_ids' => 'nullable|array',
            'course_ids.*' => 'exists:courses,id',
        ]);

        $courseIds = $validated['course_ids'] ?? [];
        unset($validated['course_ids']);

        $student = Student::create($validated);
        $student->courses()->attach($courseIds);

        return redirect()->route('students.show', $student)->with('success', 'Student added.');
    }

    public function show(Student $student)
    {
        $student->load('courses');

        return view('students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        $student->load('courses');
        $courses = Course::orderBy('name')->get();

        return view('students.edit', compact('student', 'courses'));
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:students,email,'.$student->id,
            'course_ids' => 'nullable|array',
            'course_ids.*' => 'exists:courses,id',
        ]);

        $courseIds = $validated['course_ids'] ?? [];
        unset($validated['course_ids']);

        $student->update($validated);

        // $student->courses()->sync($courseIds);

        $student->courses()->detach();
        $student->courses()->attach($courseIds);

        return redirect()->route('students.show', $student)->with('success', 'Student updated.');
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')->with('success', 'Student deleted.');
    }
}
