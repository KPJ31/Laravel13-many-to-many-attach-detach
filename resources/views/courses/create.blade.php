@extends('layouts.app')

@section('title', 'Add course')
@section('eyebrow', 'COURSE RECORD')
@section('page-heading', 'Add a course')
@section('page-description', 'Create a course that can be selected for one or more students.')

@section('content')
    <div class="form-layout">
        <section class="card form-card" aria-labelledby="course-form-title">
            <h2 id="course-form-title">Course details</h2>
            <p class="form-intro">Fields marked with <span class="required-mark">*</span> are required.</p>

            <form action="{{ route('courses.store') }}" method="POST">
                @csrf
                <div class="field-grid">
                    <div class="field">
                        <label class="label" for="name">Course name <span class="required-mark">*</span></label>
                        <input
                            class="input"
                            id="name"
                            name="name"
                            type="text"
                            value="{{ old('name') }}"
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
                            value="{{ old('code') }}"
                            placeholder="For example, CS-101"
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
                            placeholder="Briefly describe what students will learn."
                            @error('description') aria-invalid="true" aria-describedby="description-error" @enderror
                        >{{ old('description') }}</textarea>
                        @error('description')
                            <p class="field-error" id="description-error" role="alert">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="form-actions">
                    <a class="btn btn-secondary" href="{{ route('courses.index') }}">Cancel</a>
                    <button class="btn btn-primary" type="submit">Save course</button>
                </div>
            </form>
        </section>

        <aside class="form-aside" aria-label="Course form help">
            <section class="card side-card">
                <span class="section-kicker">Quick guide</span>
                <h2>About course codes</h2>
                <p>Use a short code that is easy to recognize. Each course must have a different code.</p>
                <div class="tip-row">
                    <span class="tip-number">1</span>
                    <p>Save the course to add it to the catalog.</p>
                </div>
                <div class="tip-row">
                    <span class="tip-number">2</span>
                    <p>Select it while creating or editing a student.</p>
                </div>
                <div class="tip-row">
                    <span class="tip-number">3</span>
                    <p>Open the course to see its enrolled students.</p>
                </div>
            </section>
        </aside>
    </div>
@endsection
