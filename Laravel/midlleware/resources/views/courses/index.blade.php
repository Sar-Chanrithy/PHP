@extends('layouts.app')

@section('content')
    <h1>Course Management</h1>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    @if (in_array(auth()->user()->role, ['admin', 'instructor']))
        <a href="{{ route('courses.create') }}">Create course</a>
    @endif

    @if ($courses->isEmpty())
        <p>No courses yet.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Instructor</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($courses as $course)
                    <tr>
                        <td>{{ $course->title }}</td>
                        <td>{{ $course->description }}</td>
                        <td>{{ $course->instructor?->name }}</td>
                        <td>
                            <a href="{{ route('courses.show', $course) }}">View</a>
                            @can('update', $course)
                                <a href="{{ route('courses.edit', $course) }}">Edit</a>
                            @endcan
                            @can('delete', $course)
                                <form action="{{ route('courses.destroy', $course) }}" method="POST" style="display:inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit">Delete</button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection