@extends('layouts.app')

@section('title', 'Edit student')

@section('content')
    <h1>Edit student</h1>
    <div class="card">
        <form action="{{ route('students.update', $student) }}" method="POST">
            @csrf
            @method('PUT')
            <label for="name">Name</label>
            <input id="name" name="name" value="{{ old('name', $student->name) }}" required>
            @error('name') <p class="error">{{ $message }}</p> @enderror
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email', $student->email) }}" required>
            @error('email') <p class="error">{{ $message }}</p> @enderror
            <p><a class="button secondary" href="{{ route('students.index') }}">Cancel</a> <button type="submit">Save changes</button></p>
        </form>
    </div>
@endsection
