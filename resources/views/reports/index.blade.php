@extends('layouts.app')

@section('content')
    <h2>Sales Report</h2>

    <form method="GET" class="row g-3 mb-4">

        <div class="col-md-3">
            <label for="date_from" class="form-label">Date From</label>
            <input type="date" id="date_from" name="date_from" value="{{ request('date_from') }}" class="form-control">
        </div>
        <div class="col-md-3">
            <label for="date_to" class="form-label">Date To</label>
            <input type="date" id="date_to" name="date_to" value="{{ request('date_to') }}" class="form-control">
        </div>
        <div class="col-md-3">
            <label for="customer_id" class="form-label">Customer</label>
            <select name="customer_id" id="customer_id" class="form-select">
                <option value="">-- All Customers --</option>
                @foreach ($customers as $customer)
                    <option value="{{ $customer->id }}" {{ request('customer_id') == $customer->id ? 'selected' : '' }}>
                        {{ $customer->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label for="product_id" class="form-label">Product</label>
            <select name="product_id" id="product_id" class="form-select">
                <option value="">-- All Products --</option>
                @foreach ($products as $product)
                    <option value="{{ $product->id }}" {{ request('product_id') == $product->id ? 'selected' : '' }}>
                        {{ $product->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-12">
            <button class="btn btn-primary" type="submit">Generate Report</button>
            <a href="{{ route('reports.index') }}" class="btn btn-secondary">Reset</a>
        </div>
    </form>

     <div class="mb-3">
            <a href="{{ route('reports.exportPdf', request()->query()) }}" class="btn btn-danger">Export PDF</a>
        </div>

    <div class="mb-3">
        <h5>Summary:</h5>
        <p>Total Sales: <strong>{{ $totalSalesCount }}</strong></p>
        <p>Total Amount: <strong>{{ number_format($totalAmount, 2) }} BDT</strong></p>
    </div>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Sale ID</th>
                <th>Customer</th>
                <th>Sale Date</th>
                <th>Products</th>
                <th>Total Amount</th>
            </tr>
        </thead>
        <tbody>
            @forelse($sales as $sale)
                <tr>
                    <td>{{ $sale->id }}</td>
                    <td>{{ $sale->user->name }}</td>
                    <td>{{ $sale->sale_date->format('Y-m-d') }}</td>
                    <td>
                        <ul>
                            @foreach ($sale->saleItems as $item)
                                <li>{{ $item->product->name }} (Qty: {{ $item->quantity }})</li>
                            @endforeach
                        </ul>
                    </td>
                    <td>{{ number_format($sale->total, 2) }} BDT</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">No sales found for the selected criteria.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $sales->withQueryString()->links() }}
@endsection
