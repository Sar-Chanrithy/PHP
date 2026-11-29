<main>
    <h1>Create product</h1>

    @if (session('error'))
        <p>{{ session('error') }}</p>
    @endif

    <form action="{{ route('store') }}" method="post" enctype="multipart/form-data">
        @csrf

        <input type="text" name="name" placeholder="name"><br>
        @error('name')
            <p>{{ $message }}</p>
        @enderror

        <input type="number" name="price" placeholder="price"><br>
        @error('price')
            <p>{{ $message }}</p>
        @enderror

        <input type="number" name="stock" placeholder="stock"><br>
        @error('stock')
            <p>{{ $message }}</p>
        @enderror

        <input type="file" name="image" onchange="handleChange(this)"><br>
        @error('image')
            <p>{{ $message }}</p>
        @enderror

        <img id="preview" width="100px"><br>

        <textarea name="description"></textarea><br>

        <button type="submit">submit</button>
        <button type="reset">reset</button>
    </form>
</main>

<script>
    function handleChange(input) {
        let file = input.files[0]

        document.getElementById('preview').src = URL.createObjectURL(file)
    }
</script>