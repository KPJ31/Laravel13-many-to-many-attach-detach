@extends('layouts.app')

@section('title', 'Add student')
@section('eyebrow', 'STUDENT RECORD')
@section('page-heading', 'Add a student')
@section('page-description', 'Enter the student details and choose the courses they are taking.')

@section('content')
    <div class="form-layout">
        <section class="card form-card" aria-labelledby="student-form-title">
            <h2 id="student-form-title">Student details</h2>
            <p class="form-intro">Fields marked with <span class="required-mark">*</span> are required.</p>

            <form action="{{ route('students.store') }}" method="POST">
                @csrf
                <div class="field-grid">
                    <div class="field">
                        <label class="label" for="name">Full name <span class="required-mark">*</span></label>
                        <input
                            class="input"
                            id="name"
                            name="name"
                            type="text"
                            value="{{ old('name') }}"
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
                            value="{{ old('email') }}"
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
                            <p class="section-kicker">Many-to-many relationship</p>
                            <h2>Choose courses</h2>
                            <p>Select every course this student is taking. You can also do this later.</p>
                        </div>
                    </div>

                    @if ($courses->isEmpty())
                        <div class="course-empty">
                            There are no courses yet. Save the student, then add courses from the Courses page.
                        </div>
                    @else
                        <div class="course-list">
                            @foreach ($courses as $course)
                                <label class="course-option" for="course_{{ $course->id }}">
                                    <input
                                        id="course_{{ $course->id }}"
                                        name="course_ids[]"
                                        type="checkbox"
                                        value="{{ $course->id }}"
                                        @checked(in_array($course->id, old('course_ids', [])))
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
                    <a class="btn btn-secondary" href="{{ route('students.index') }}">Cancel</a>
                    <button class="btn btn-primary" type="submit">Save student</button>
                </div>
            </form>
        </section>

        <aside class="form-aside" aria-label="Student form help">
            <section class="card side-card">
                <span class="section-kicker">Quick guide</span>
                <h2>What happens next?</h2>
                <div class="tip-row">
                    <span class="tip-number">1</span>
                    <p>The student is saved to the student list.</p>
                </div>
                <div class="tip-row">
                    <span class="tip-number">2</span>
                    <p>Checked courses are connected through the course student table.</p>
                </div>
                <div class="tip-row">
                    <span class="tip-number">3</span>
                    <p>You can change the course selection later from Edit student.</p>
                </div>
            </section>
        </aside>
    </div>
@endsection
