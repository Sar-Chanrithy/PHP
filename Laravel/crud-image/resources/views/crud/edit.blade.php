<main>
    <h1>Update Product</h1>

    @if (session('error'))
        <p>{{ session('error') }}</p>
    @endif

    <form action="{{ route('update', $product->id) }}" method="post" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <input type="text" name="name" value="{{ $product->name }}"><br>
        <input type="number" name="price" value="{{ $product->price }}"><br>
        <input type="number" name="stock" value="{{ $product->stock }}"><br>
        <input type="file" name="image" onchange="handleChange(this)"><br>

        <img id="preview" src="{{ asset('storage/' . $product->image) }}" width="100px" alt="{{ $product->name }}"><br>

        <textarea name="description">{{ $product->description }}</textarea><br>

        <button type="submit">update</button>
    </form>
</main>
<script>
    function handleChange(input) {
        let file = input.files[0]

        document.getElementById('preview').src = URL.createObjectURL(file)
    }
</script>
