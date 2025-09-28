@extends('layouts.app')

@section('content')
    <h2>Sales Listing</h2>

    <!-- Add navigation to trash -->
    <div class="mb-3">
        <a href="{{ route('sales.trash') }}" class="btn btn-warning">View Trash</a>
    </div>

    <form method="GET" class="row g-3 mb-3" id="filterForm">
        <div class="col-md-3">
            <input type="text" name="customer_name" placeholder="Customer Name" value="{{ request('customer_name') }}" class="form-control">
        </div>
        <div class="col-md-3">
            <input type="text" name="product_name" placeholder="Product Name" value="{{ request('product_name') }}" class="form-control">
        </div>
        <div class="col-md-2">
            <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control">
        </div>
        <div class="col-md-2">
            <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control">
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="{{ route('sales.index') }}" class="btn btn-secondary">Reset</a>
        </div>
    </form>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Sale ID</th>
                <th>Notes</th>
                <th>Customer</th>
                <th>Sale Date</th>
                <th>Items</th>
                <th>Total Amount</th>
                <th>Actions</th> <!-- Added Actions column -->
            </tr>
        </thead>
        <tbody>
            @forelse($sales as $sale)
                <tr>
                    <td>{{ $sale->id }}</td>
                    <td><a href="{{ route('notes.index', ['type' => 'sales', 'id' => $sale->id]) }}" class="btn btn-sm btn-info">Notes</a></td>
                    <td>{{ $sale->user->name }}</td>
                    <td>{{ \Carbon\Carbon::parse($sale->sale_date)->format('Y-m-d') }}</td>
                    <td>
                        <ul>
                            @foreach($sale->saleItems as $item)
                                <li>{{ $item->product->name }} (Qty: {{ $item->quantity }})</li>
                            @endforeach
                        </ul>
                    </td>
                    <td>{{ number_format($sale->total, 2) }} BDT</td>
                    <td>
                        <!-- Delete form -->
                        <form action="{{ route('sales.destroy', $sale->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Move this sale to trash?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7">No sales found.</td></tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td colspan="5" class="text-end"><strong>Page Total:</strong></td>
                <td><strong>{{ number_format($pageTotal, 2) }} BDT</strong></td>
                <td></td>
            </tr>
        </tfoot>
    </table>

    {{ $sales->withQueryString()->links() }}
@endsection
