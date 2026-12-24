@extends('layouts.app')

@section('title', 'Edit student')
@section('eyebrow', 'STUDENT RECORD')
@section('page-heading', 'Edit student')
@section('page-description', 'Update student details and manage course enrollment in one place.')

@section('content')
    <div class="form-layout">
        <section class="card form-card" aria-labelledby="student-form-title">
            <h2 id="student-form-title">Student details</h2>
            <p class="form-intro">Uncheck a course to remove its enrollment when you save.</p>

            <form action="{{ route('students.update', $student) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="field-grid">
                    <div class="field">
                        <label class="label" for="name">Full name <span class="required-mark">*</span></label>
                        <input
                            class="input"
                            id="name"
                            name="name"
                            type="text"
                            value="{{ old('name', $student->name) }}"
                            autocomplete="name"
                            required
                            @error('name') aria-invalid="true" aria-describedby="name-error" @enderror
                        >
                        @error('name')
                            <p class="field-error" id="name-error" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="field">
                        <label class="label" for="email">Email address <span class="required-mark">*</span></label>
                        <input
                            class="input"
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email', $student->email) }}"
                            autocomplete="email"
                            required
                            @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                        >
                        @error('email')
                            <p class="field-error" id="email-error" role="alert">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="form-section">
                    <div class="section-heading">
                        <div>
                            <p class="section-kicker">Enrollment</p>
                            <h2>Student courses</h2>
                            <p>Checked courses stay connected. Uncheck courses to remove them.</p>
                        </div>
                    </div>

                    @if ($courses->isEmpty())
                        <div class="course-empty">No courses have been created yet.</div>
                    @else
                        <div class="course-list">
                            @foreach ($courses as $course)
                                <label class="course-option" for="course_{{ $course->id }}">
                                    <input
                                        id="course_{{ $course->id }}"
                                        name="course_ids[]"
                                        type="checkbox"
                                        value="{{ $course->id }}"
                                        @checked(in_array($course->id, old('course_ids', $student->courses->modelKeys())))
                                    >
                                    <span>
                                        <strong>{{ $course->name }}</strong>
                                        <span>{{ $course->code }}</span>
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    @endif
                    @error('course_ids')
                        <p class="field-error" role="alert">{{ $message }}</p>
                    @enderror
                    @error('course_ids.*')
                        <p class="field-error" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-actions">
                    <a class="btn btn-secondary" href="{{ route('students.show', $student) }}">Cancel</a>
                    <button class="btn btn-primary" type="submit">Save changes</button>
                </div>
            </form>
        </section>

        <aside class="form-aside" aria-label="Enrollment help">
            <section class="card side-card">
                <span class="section-kicker">Course selection</span>
                <h2>Keep enrollment clear</h2>
                <div class="tip-row">
                    <span class="tip-number">✓</span>
                    <p>Leave a course checked to keep the student enrolled.</p>
                </div>
                <div class="tip-row">
                    <span class="tip-number">−</span>
                    <p>Uncheck a course and save to remove only the enrollment link.</p>
                </div>
                <div class="tip-row">
                    <span class="tip-number">+</span>
                    <p>Check another course and save to add the new enrollment.</p>
                </div>
            </section>
        </aside>
    </div>
@endsection
