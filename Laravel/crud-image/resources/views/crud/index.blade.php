<main>
    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Image</th>
                <th>Description</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $product)
                <tr>
                    <td>{{ $product->id }}</td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->price }}</td>
                    <td>{{ $product->stock }}</td>
                    <td><img src="{{ asset('storage/' . $product->image) }}" alt="100px" alt="{{ $product->name }}">
                    </td>
                    <td>{{ $product->description }}</td>
                    <td>
                        <button href="">view</button>
                        <a href="{{ route('edit', $product->id) }}">edit</a>
                        <form action="{{ route('destroy', $product->id) }}" method="post"
                                onsubmit="return confirm('Do you want to delete this product?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</main>
