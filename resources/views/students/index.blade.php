@extends('layouts.app')

@section('title', 'Students')
@section('eyebrow', 'PEOPLE & ENROLLMENT')
@section('page-heading', 'Students')
@section('page-description', 'Manage student records and see how each student is connected to your courses.')

@section('page-action')
    <a class="btn btn-primary hero-action" href="{{ route('students.create') }}">
        <span aria-hidden="true">+</span>
        Add student
    </a>
@endsection

@section('content')
    <section aria-label="Student overview">
        <div class="stats-grid">
            <article class="stat-card">
                <span class="stat-icon" aria-hidden="true">S</span>
                <span>
                    <strong class="stat-value">{{ $students->count() }}</strong>
                    <span class="stat-label">Total students</span>
                </span>
            </article>
            <article class="stat-card">
                <span class="stat-icon" aria-hidden="true">↗</span>
                <span>
                    <strong class="stat-value">{{ $students->sum('courses_count') }}</strong>
                    <span class="stat-label">Course enrollments</span>
                </span>
            </article>
        </div>
    </section>

    <section aria-labelledby="student-list-title">
        <div class="section-heading">
            <div>
                <p class="section-kicker">Directory</p>
                <h2 id="student-list-title">All students</h2>
                <p>View a student or update their course selections.</p>
            </div>
        </div>

        @if ($students->isEmpty())
            <div class="card empty-state">
                <span class="empty-icon" aria-hidden="true">S</span>
                <h3>Your student list is ready</h3>
                <p>Add your first student, then choose their courses from the create form.</p>
                <a class="btn btn-primary" href="{{ route('students.create') }}">Add first student</a>
            </div>
        @else
            <div class="card table-card">
                <div class="table-wrap">
                    <table class="data-table">
                        <caption class="visually-hidden">Student records and course enrollment counts</caption>
                        <thead>
                            <tr>
                                <th scope="col">Student</th>
                                <th scope="col">Email</th>
                                <th scope="col">Courses</th>
                                <th scope="col"><span class="visually-hidden">Actions</span></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($students as $student)
                                <tr>
                                    <td>
                                        <div class="person-cell">
                                            <span class="avatar" aria-hidden="true">{{ substr($student->name, 0, 1) }}</span>
                                            <span class="table-primary">{{ $student->name }}</span>
                                        </div>
                                    </td>
                                    <td>{{ $student->email }}</td>
                                    <td><span class="count-pill">{{ $student->courses_count }} {{ Str::plural('course', $student->courses_count) }}</span></td>
                                    <td>
                                        <div class="actions">
                                            <a class="action-link" href="{{ route('students.show', $student) }}">View</a>
                                            <a class="action-link" href="{{ route('students.edit', $student) }}">Edit</a>
                                            <form action="{{ route('students.destroy', $student) }}" method="POST" onsubmit="return confirm('Delete this student?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="action-link danger-link" type="submit">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </section>
@endsection
