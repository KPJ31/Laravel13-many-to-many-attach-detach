@extends('layouts.app')

@section('title', 'Courses')
@section('eyebrow', 'LEARNING CATALOG')
@section('page-heading', 'Courses')
@section('page-description', 'Create course records and see how many students are enrolled in each one.')

@section('page-action')
    <a class="btn btn-primary hero-action" href="{{ route('courses.create') }}">
        <span aria-hidden="true">+</span>
        Add course
    </a>
@endsection

@section('content')
    <section aria-label="Course overview">
        <div class="stats-grid">
            <article class="stat-card">
                <span class="stat-icon" aria-hidden="true">C</span>
                <span>
                    <strong class="stat-value">{{ $courses->count() }}</strong>
                    <span class="stat-label">Total courses</span>
                </span>
            </article>
            <article class="stat-card">
                <span class="stat-icon" aria-hidden="true">S</span>
                <span>
                    <strong class="stat-value">{{ $courses->sum('students_count') }}</strong>
                    <span class="stat-label">Course enrollments</span>
                </span>
            </article>
        </div>
    </section>

    <section aria-labelledby="course-list-title">
        <div class="section-heading">
            <div>
                <p class="section-kicker">Catalog</p>
                <h2 id="course-list-title">All courses</h2>
                <p>Course records and their current student counts.</p>
            </div>
        </div>

        @if ($courses->isEmpty())
            <div class="card empty-state">
                <span class="empty-icon" aria-hidden="true">C</span>
                <h3>Your course catalog is ready</h3>
                <p>Add a course before selecting courses for students.</p>
                <a class="btn btn-primary" href="{{ route('courses.create') }}">Add first course</a>
            </div>
        @else
            <div class="card table-card">
                <div class="table-wrap">
                    <table class="data-table">
                        <caption class="visually-hidden">Courses and student enrollment counts</caption>
                        <thead>
                            <tr>
                                <th scope="col">Course</th>
                                <th scope="col">Course code</th>
                                <th scope="col">Students</th>
                                <th scope="col"><span class="visually-hidden">Actions</span></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($courses as $course)
                                <tr>
                                    <td>
                                        <span class="table-primary">{{ $course->name }}</span>
                                        <span class="table-secondary">{{ $course->description ?: 'No description' }}</span>
                                    </td>
                                    <td><span class="code-pill">{{ $course->code }}</span></td>
                                    <td><span class="count-pill">{{ $course->students_count }} {{ Str::plural('student', $course->students_count) }}</span></td>
                                    <td>
                                        <div class="actions">
                                            <a class="action-link" href="{{ route('courses.show', $course) }}">View</a>
                                            <a class="action-link" href="{{ route('courses.edit', $course) }}">Edit</a>
                                            <form action="{{ route('courses.destroy', $course) }}" method="POST" onsubmit="return confirm('Delete this course?')">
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
