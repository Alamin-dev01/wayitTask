@extends('layouts.app')

@section('content')
    <h2>Trash - Deleted Sales</h2>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Sale ID</th>
                <th>Customer</th>
                <th>Sale Date</th>
                <th>Total Amount</th>
                <th>Deleted At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($sales as $sale)
                <tr>
                    <td>{{ $sale->id }}</td>
                    <td>{{ $sale->user->name }}</td>
                    <td>{{ $sale->sale_date->format('Y-m-d') }}</td>
                    <td>{{ number_format($sale->total, 2) }} BDT</td>
                    <td>{{ $sale->deleted_at->format('Y-m-d H:i:s') }}</td>
                    <td>
                        <form action="{{ route('sales.restore', $sale->id) }}" method="POST" onsubmit="return confirm('Restore this sale?');">
                            @csrf
                            <button type="submit" class="btn btn-success btn-sm">Restore</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">No deleted sales.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $sales->links() }}
@endsection
