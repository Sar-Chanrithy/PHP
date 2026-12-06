@extends('layouts.app')

@section('content')
    <h1>{{ $course->title }}</h1>
    <p>{{ $course->description }}</p>
    <p>Instructor: {{ $course->instructor?->name }}</p>
    <a href="{{ route('courses.index') }}">Back</a>
@endsection
