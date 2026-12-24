@extends('layouts.app')

@section('title', $student->name)

@section('content')
    <div class="row">
        <div><h1>{{ $student->name }}</h1><p>{{ $student->email }}</p></div>
        <div>
            <a class="button" href="{{ route('students.edit', $student) }}">Edit student and courses</a>
            <a class="button secondary" href="{{ route('students.index') }}">All students</a>
        </div>
    </div>
    <section class="card">
        <h2>Enrolled courses</h2>
        @forelse ($student->courses as $course)
            <p><strong>{{ $course->name }}</strong> ({{ $course->code }})</p>
        @empty
            <p>This student is not enrolled in any course.</p>
        @endforelse
    </section>
@endsection
