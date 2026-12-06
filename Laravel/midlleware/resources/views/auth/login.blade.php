<main>
    <h2>Login Form</h2>
    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif
    @if(session('error'))
        <p>{{ session('error') }}</p>
    @endif
    <form action="{{ route('authenticate') }}" method="post">
        @csrf
        <input type="email" name="email"  placeholder="email"><br>
        @error('email')
            <p>{{ $message }}</p>
        @enderror
        <input type="password" name="password" placeholder="password"><br>
        @error('password')
            <p>{{ $message }}</p>
        @enderror
        <button type="submit">login</button>
    </form>
    <a href="{{ route('register') }}">register</a>
</main>