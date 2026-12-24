@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <div class="row">
        <h1>Courses</h1>
        <a class="button" href="{{ route('courses.create') }}">Add course</a>
    </div>
    <div class="card">
        <table>
            <thead><tr><th>Course</th><th>Code</th><th>Students</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse ($courses as $course)
                    <tr>
                        <td>{{ $course->name }}</td>
                        <td>{{ $course->code }}</td>
                        <td>{{ $course->students_count }}</td>
                        <td>
                            <a href="{{ route('courses.show', $course) }}">View</a>
                            <a href="{{ route('courses.edit', $course) }}">Edit</a>
                            <form class="inline" action="{{ route('courses.destroy', $course) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="danger" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4">No courses yet. Add a course to begin.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
