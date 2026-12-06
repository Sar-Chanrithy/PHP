@extends('layouts.app')

@section('content')

    <h2>Instructor Portal</h2>
    <p>Welcome {{ auth()->user()->name }}</p>
    <p><a href="{{ route('courses.index') }}">Manage Courses</a></p>
    <form action="{{ route('logout') }}" method="post">
        @csrf
        <button type="submit">Logout</button>
    </form>
@endsection