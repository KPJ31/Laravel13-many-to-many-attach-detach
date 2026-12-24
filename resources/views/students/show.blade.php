@extends('layouts.app')

@section('title', $student->name)
@section('eyebrow', 'STUDENT PROFILE')
@section('page-heading', $student->name)
@section('page-description', 'Student profile and current course enrollment.')

@section('page-action')
    <a class="btn btn-primary hero-action" href="{{ route('students.edit', $student) }}">Edit student and courses</a>
@endsection

@section('content')
    <div class="detail-grid">
        <section class="card detail-card" aria-labelledby="student-info-title">
            <p class="section-kicker">Profile</p>
            <h2 id="student-info-title">Student information</h2>
            <dl class="detail-list">
                <div class="detail-row">
                    <dt>Full name</dt>
                    <dd>{{ $student->name }}</dd>
                </div>
                <div class="detail-row">
                    <dt>Email address</dt>
                    <dd>{{ $student->email }}</dd>
                </div>
                <div class="detail-row">
                    <dt>Enrolled courses</dt>
                    <dd>{{ $student->courses->count() }}</dd>
                </div>
            </dl>
            <div class="form-actions">
                <a class="btn btn-secondary" href="{{ route('students.index') }}">Back to students</a>
            </div>
        </section>

        <section class="card detail-card" aria-labelledby="enrollment-title">
            <p class="section-kicker">Many-to-many relationship</p>
            <h2 id="enrollment-title">Enrolled courses</h2>
            @forelse ($student->courses as $course)
                <a class="enrollment-item" href="{{ route('courses.show', $course) }}">
                    <span class="stat-icon" aria-hidden="true">C</span>
                    <span>
                        <strong>{{ $course->name }}</strong>
                        <span>{{ $course->code }}</span>
                    </span>
                </a>
            @empty
                <div class="detail-empty">This student has no course enrollments yet. Select Edit student and courses to add some.</div>
            @endforelse
        </section>
    </div>
@endsection
