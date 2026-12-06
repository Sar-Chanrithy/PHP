<main>

    <h2>Register Form</h2>
    @if(session('error'))
        <p>{{ session('error') }}</p>
    @endif
    <form action="{{ route('store') }}" method="post">
        @csrf
        <input type="text" name="name" value="{{ old('name') }}"  placeholder="name"><br>
        @error('name')
            <p>{{ $message }}</p>
        @enderror
        <input type="email" name="email" value="{{ old('email') }}"  placeholder="email"><br>
        @error('email')
            <p>{{ $message }}</p>
        @enderror
        <input type="password" name="password" value="{{ old('password') }}" placeholder="password"><br>
        @error('password')
            <p>{{ $message }}</p>
        @enderror
        <button type="submit">register</button>
    </form>
</main>