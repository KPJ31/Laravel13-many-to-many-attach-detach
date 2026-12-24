@extends('layouts.app')

@section('title', $course->name)

@section('content')
    <div class="row">
        <div><h1>{{ $course->name }}</h1><p>{{ $course->code }}</p></div>
        <a class="button secondary" href="{{ route('courses.index') }}">All courses</a>
    </div>
    <div class="card">
        <h2>About this course</h2>
        <p>{{ $course->description ?: 'No description has been added.' }}</p>
    </div>
    <div class="card">
        <h2>Enrolled students</h2>
        @forelse ($course->students as $student)
            <p><a href="{{ route('students.show', $student) }}">{{ $student->name }}</a> — {{ $student->email }}</p>
        @empty
            <p>No students are enrolled in this course yet.</p>
        @endforelse
        <p><a href="{{ route('students.index') }}">Open a student to attach this course.</a></p>
    </div>
@endsection
