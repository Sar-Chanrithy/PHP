@extends('layouts.app')

@section('content')
    <h1>Create Course</h1>

    @if ($errors->any())
        <div>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('courses.store') }}" method="POST">
        @csrf

        <label for="title">Title</label>
        <input id="title" name="title" type="text" value="{{ old('title') }}" required>

        <label for="description">Description</label>
        <textarea id="description" name="description">{{ old('description') }}</textarea>

        <button type="submit">Create Course</button>
        <a href="{{ route('courses.index') }}">Cancel</a>
    </form>
@endsection