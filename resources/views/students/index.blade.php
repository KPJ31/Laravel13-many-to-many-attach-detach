@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <div class="row">
        <h1>Students</h1>
        <a class="button" href="{{ route('students.create') }}">Add student</a>
    </div>
    <div class="card">
        <table>
            <thead><tr><th>Name</th><th>Email</th><th>Courses</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse ($students as $student)
                    <tr>
                        <td>{{ $student->name }}</td>
                        <td>{{ $student->email }}</td>
                        <td>{{ $student->courses_count }}</td>
                        <td>
                            <a href="{{ route('students.show', $student) }}">View</a>
                            <a href="{{ route('students.edit', $student) }}">Edit</a>
                            <form class="inline" action="{{ route('students.destroy', $student) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="danger" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4">No students yet. Add a student to begin.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
