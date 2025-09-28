@extends('layouts.app')

@section('content')
    <h2>Products</h2>

    <div class="mb-3">
        <a href="{{ route('products.create') }}" class="btn btn-primary">Add New Product</a>
        <a href="{{ route('sales.index') }}" class="btn btn-secondary">View Sales</a>
        <a href="{{ route('sales.trash') }}" class="btn btn-warning">View Trash</a>
    </div>

    <form method="GET" class="mb-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name or SKU" class="form-control" style="max-width: 300px;">
    </form>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Name</th>
                <th>SKU</th>
                <th>Price (BDT)</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $product)
                <tr>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->sku }}</td>
                    <td>{{ number_format($product->price, 2) }}</td>
                    <td>{{ $product->description }}</td>
                    <td>
                        <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('products.destroy', $product) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('Delete this product?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger" type="submit">Delete</button>
                        </form>
                        <!-- Fixed notes route -->
                        <a href="{{ route('notes.index', ['type' => 'products', 'id' => $product->id]) }}" class="btn btn-sm btn-info">Notes</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">No products found.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $products->withQueryString()->links() }}
@endsection
