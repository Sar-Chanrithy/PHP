@extends('layouts.app')

@section('content')

    <h2>Student Portal</h2>
    <p>Welcome {{ auth()->user()->name }}</p>
    <form action="{{ route('logout') }}" method="post">
        @csrf
        <button type="submit">Logout</button>
    </form>
@endsection