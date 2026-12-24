@extends('layouts.app')

@section('title', $course->name)
@section('eyebrow', 'COURSE DETAILS')
@section('page-heading', $course->name)
@section('page-description', 'Course information and the students currently enrolled.')

@section('page-action')
    <a class="btn btn-primary hero-action" href="{{ route('courses.edit', $course) }}">Edit course</a>
@endsection

@section('content')
    <div class="detail-grid">
        <section class="card detail-card" aria-labelledby="course-info-title">
            <p class="section-kicker">Catalog record</p>
            <h2 id="course-info-title">About this course</h2>
            <dl class="detail-list">
                <div class="detail-row">
                    <dt>Course name</dt>
                    <dd>{{ $course->name }}</dd>
                </div>
                <div class="detail-row">
                    <dt>Course code</dt>
                    <dd>{{ $course->code }}</dd>
                </div>
                <div class="detail-row">
                    <dt>Students enrolled</dt>
                    <dd>{{ $course->students->count() }}</dd>
                </div>
            </dl>
            <p>{{ $course->description ?: 'No course description has been added.' }}</p>
            <div class="form-actions">
                <a class="btn btn-secondary" href="{{ route('courses.index') }}">Back to courses</a>
            </div>
        </section>

        <section class="card detail-card" aria-labelledby="enrolled-students-title">
            <p class="section-kicker">Many-to-many relationship</p>
            <h2 id="enrolled-students-title">Enrolled students</h2>
            @forelse ($course->students as $student)
                <a class="enrollment-item" href="{{ route('students.show', $student) }}">
                    <span class="stat-icon" aria-hidden="true">S</span>
                    <span>
                        <strong>{{ $student->name }}</strong>
                        <span>{{ $student->email }}</span>
                    </span>
                </a>
            @empty
                <div class="detail-empty">No students are enrolled in this course yet.</div>
                <p><a class="text-link" href="{{ route('students.index') }}">Open a student to add this course.</a></p>
            @endforelse
        </section>
    </div>
@endsection
