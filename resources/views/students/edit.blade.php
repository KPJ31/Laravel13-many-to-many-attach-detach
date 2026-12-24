@extends('layouts.app')

@section('title', 'Edit student')

@section('content')
    <h1>Edit student</h1>
    <div class="card">
        <form action="{{ route('students.update', $student) }}" method="POST">
            @csrf
            @method('PUT')
            <label for="name">Name</label>
            <input id="name" name="name" value="{{ old('name', $student->name) }}" required>
            @error('name') <p class="error">{{ $message }}</p> @enderror
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email', $student->email) }}" required>
            @error('email') <p class="error">{{ $message }}</p> @enderror
            <h2>Courses</h2>
            <p>Checked courses stay attached. Uncheck a course to detach it when you save.</p>
            @forelse ($courses as $course)
                <div class="course-option">
                    <input
                        id="course_{{ $course->id }}"
                        name="course_ids[]"
                        type="checkbox"
                        value="{{ $course->id }}"
                        @checked(in_array($course->id, old('course_ids', $student->courses->modelKeys())))
                    >
                    <label for="course_{{ $course->id }}">
                        <strong>{{ $course->name }}</strong> ({{ $course->code }})
                    </label>
                </div>
            @empty
                <p>No courses have been created yet.</p>
            @endforelse
            @error('course_ids') <p class="error">{{ $message }}</p> @enderror
            @error('course_ids.*') <p class="error">{{ $message }}</p> @enderror
            <p><a class="button secondary" href="{{ route('students.index') }}">Cancel</a> <button type="submit">Save changes</button></p>
        </form>
    </div>
@endsection
