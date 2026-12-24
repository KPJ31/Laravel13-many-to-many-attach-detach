@extends('layouts.app')

@section('title', 'Add course')

@section('content')
    <h1>Add course</h1>
    <div class="card">
        <form action="{{ route('courses.store') }}" method="POST">
            @csrf
            <label for="name">Course name</label>
            <input id="name" name="name" value="{{ old('name') }}" required>
            @error('name') <p class="error">{{ $message }}</p> @enderror
            <label for="code">Course code</label>
            <input id="code" name="code" value="{{ old('code') }}" required>
            @error('code') <p class="error">{{ $message }}</p> @enderror
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="4">{{ old('description') }}</textarea>
            @error('description') <p class="error">{{ $message }}</p> @enderror
            <p><a class="button secondary" href="{{ route('courses.index') }}">Cancel</a> <button type="submit">Save course</button></p>
        </form>
    </div>
@endsection
