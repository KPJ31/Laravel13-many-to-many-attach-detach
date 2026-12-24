@extends('layouts.app')

@section('title', 'Add student')

@section('content')
    <h1>Add student</h1>
    <div class="card">
        <form action="{{ route('students.store') }}" method="POST">
            @csrf
            <label for="name">Name</label>
            <input id="name" name="name" value="{{ old('name') }}" required>
            @error('name') <p class="error">{{ $message }}</p> @enderror
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required>
            @error('email') <p class="error">{{ $message }}</p> @enderror
            <p><a class="button secondary" href="{{ route('students.index') }}">Cancel</a> <button type="submit">Save student</button></p>
        </form>
    </div>
@endsection
