@extends('layouts.app')

@section('content')
    <h1>Edit Course</h1>

    @if ($errors->any())
        <div>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('courses.update', $course) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="title">Title</label>
        <input id="title" name="title" type="text" value="{{ old('title', $course->title) }}" required>

        <label for="description">Description</label>
        <textarea id="description" name="description">{{ old('description', $course->description) }}</textarea>

        <button type="submit">Update Course</button>
        <a href="{{ route('courses.index') }}">Cancel</a>
    </form>
@endsection