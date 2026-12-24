@extends('layouts.app')

@section('title', 'Add student')

@section('content')
    <h1>Add student</h1>
    <div class="card">
        <form action="{{ route('students.store') }}" method="POST">
            @csrf
            <label for="name">Name</label>
            <input id="name" name="name" value="{{ old('name') }}" required>
            @error('name') <p class="error">{{ $message }}</p> @enderror
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required>
            @error('email') <p class="error">{{ $message }}</p> @enderror
            <h2>Courses</h2>
            <p>Select the courses this student will take. You can leave them all unchecked.</p>
            @forelse ($courses as $course)
                <div class="course-option">
                    <input
                        id="course_{{ $course->id }}"
                        name="course_ids[]"
                        type="checkbox"
                        value="{{ $course->id }}"
                        @checked(in_array($course->id, old('course_ids', [])))
                    >
                    <label for="course_{{ $course->id }}">
                        <strong>{{ $course->name }}</strong> ({{ $course->code }})
                    </label>
                </div>
            @empty
                <p>No courses yet. You can add courses later from the Courses page.</p>
            @endforelse
            @error('course_ids') <p class="error">{{ $message }}</p> @enderror
            @error('course_ids.*') <p class="error">{{ $message }}</p> @enderror
            <p><a class="button secondary" href="{{ route('students.index') }}">Cancel</a> <button type="submit">Save student</button></p>
        </form>
    </div>
@endsection
