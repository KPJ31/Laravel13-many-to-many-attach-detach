@extends('layouts.app')

@section('title', 'Edit course')
@section('eyebrow', 'COURSE RECORD')
@section('page-heading', 'Edit course')
@section('page-description', 'Update the course details shown in the catalog and student enrollment forms.')

@section('content')
    <div class="form-layout">
        <section class="card form-card" aria-labelledby="course-form-title">
            <h2 id="course-form-title">Course details</h2>
            <p class="form-intro">Fields marked with <span class="required-mark">*</span> are required.</p>

            <form action="{{ route('courses.update', $course) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="field-grid">
                    <div class="field">
                        <label class="label" for="name">Course name <span class="required-mark">*</span></label>
                        <input
                            class="input"
                            id="name"
                            name="name"
                            type="text"
                            value="{{ old('name', $course->name) }}"
                            required
                            @error('name') aria-invalid="true" aria-describedby="name-error" @enderror
                        >
                        @error('name')
                            <p class="field-error" id="name-error" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="field">
                        <label class="label" for="code">Course code <span class="required-mark">*</span></label>
                        <input
                            class="input"
                            id="code"
                            name="code"
                            type="text"
                            value="{{ old('code', $course->code) }}"
                            required
                            @error('code') aria-invalid="true" aria-describedby="code-error" @enderror
                        >
                        @error('code')
                            <p class="field-error" id="code-error" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="field field-full">
                        <label class="label" for="description">Description <span class="optional-mark">(optional)</span></label>
                        <textarea
                            class="input"
                            id="description"
                            name="description"
                            rows="4"
                            @error('description') aria-invalid="true" aria-describedby="description-error" @enderror
                        >{{ old('description', $course->description) }}</textarea>
                        @error('description')
                            <p class="field-error" id="description-error" role="alert">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="form-actions">
                    <a class="btn btn-secondary" href="{{ route('courses.show', $course) }}">Cancel</a>
                    <button class="btn btn-primary" type="submit">Save changes</button>
                </div>
            </form>
        </section>

        <aside class="form-aside" aria-label="Course information">
            <section class="card side-card">
                <span class="section-kicker">Course code</span>
                <h2>{{ $course->code }}</h2>
                <p>This code is used to identify the course in the catalog and in student course selection.</p>
            </section>
        </aside>
    </div>
@endsection
