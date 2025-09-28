<!DOCTYPE html>
<html>
<head>
    <title>Sales Report PDF</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #000; padding: 5px; text-align: left; }
        th { background-color: #eee; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
    </style>
</head>
<body>
    <h2>Sales Report</h2>
    <table>
        <thead>
            <tr>
                <th>Sale ID</th>
                <th>Customer</th>
                <th>Sale Date</th>
                <th>Product</th>
                <th>Quantity</th>
                <th>Price (BDT)</th>
                <th>Discount (BDT)</th>
                <th>Line Total (BDT)</th>
                <th>Sale Total (BDT)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sales as $sale)
                @foreach($sale->saleItems as $item)
                    <tr>
                        <td class="text-center">{{ $sale->id }}</td>
                        <td>{{ $sale->user->name }}</td>
                        <td class="text-center">{{ $sale->sale_date->format('Y-m-d') }}</td>
                        <td>{{ $item->product->name }}</td>
                        <td class="text-center">{{ $item->quantity }}</td>
                        <td class="text-right">{{ number_format($item->price, 2) }}</td>
                        <td class="text-right">{{ number_format($item->discount, 2) }}</td>
                        <td class="text-right">{{ number_format(($item->price * $item->quantity) - $item->discount, 2) }}</td>
                        @if ($loop->first)
                            <td class="text-right" rowspan="{{ $sale->saleItems->count() }}">{{ number_format($sale->total, 2) }}</td>
                        @endif
                    </tr>
                @endforeach
            @endforeach
        </tbody>
    </table>
</body>
</html>
