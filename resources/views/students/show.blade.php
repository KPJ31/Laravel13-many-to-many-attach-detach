@extends('layouts.app')

@section('title', $student->name)

@section('content')
    <div class="row">
        <div><h1>{{ $student->name }}</h1><p>{{ $student->email }}</p></div>
        <a class="button secondary" href="{{ route('students.index') }}">All students</a>
    </div>
    <section class="card">
        <h2>Enrolled courses</h2>
        @forelse ($student->courses as $course)
            <div class="row">
                <p><strong>{{ $course->name }}</strong> ({{ $course->code }})</p>
                <form action="{{ route('students.courses.detach', [$student, $course]) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button class="danger" type="submit">Detach course</button>
                </form>
            </div>
        @empty
            <p>This student is not enrolled in any course.</p>
        @endforelse
    </section>
    <section class="card">
        <h2>Attach a course</h2>
        @if ($availableCourses->isEmpty())
            <p>All courses are attached, or no courses have been created yet.</p>
        @else
            <form action="{{ route('students.courses.attach', $student) }}" method="POST">
                @csrf
                <p>Choose one or more courses, then select Attach courses.</p>
                @foreach ($availableCourses as $course)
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
                @endforeach
                @error('course_ids')
                    <p class="error">{{ $message }}</p>
                @enderror
                @error('course_ids.*')
                    <p class="error">{{ $message }}</p>
                @enderror
                <p>
                    <button type="submit">Attach courses</button>
                </p>
            </form>
        @endif
    </section>
@endsection
