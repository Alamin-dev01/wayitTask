<?php

namespace App\Http\Controllers;

use App\Exports\SalesReportExport;
use App\Models\Sale;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = Sale::with(['user', 'saleItems.product']);

        if ($request->filled('date_from')) {
            $query->where('sale_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('sale_date', '<=', $request->date_to);
        }
        if ($request->filled('customer_id')) {
            $query->where('user_id', $request->customer_id);
        }
        if ($request->filled('product_id')) {
            $query->whereHas('saleItems', function ($q) use ($request) {
                $q->where('product_id', $request->product_id);
            });
        }

        $sales = $query->orderBy('sale_date', 'desc')->paginate(15);

        $totalSalesCount = $sales->total();
        $totalAmount = $sales->sum('total');

        $customers = \App\Models\User::orderBy('name')->get();
        $products = \App\Models\Product::orderBy('name')->get();

        return view('reports.index', compact(
            'sales', 'totalSalesCount', 'totalAmount', 'customers', 'products'
        ));
    }

    public function exportPdf(Request $request)
    {
        $query = Sale::with(['user', 'saleItems.product']);

        if ($request->filled('date_from')) {
            $query->where('sale_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('sale_date', '<=', $request->date_to);
        }
        if ($request->filled('customer_id')) {
            $query->where('user_id', $request->customer_id);
        }
        if ($request->filled('product_id')) {
            $query->whereHas('saleItems', function ($q) use ($request) {
                $q->where('product_id', $request->product_id);
            });
        }

        $sales = $query->orderBy('sale_date', 'desc')->get();

        $pdf = Pdf::loadView('reports.export_pdf', compact('sales'));

        return $pdf->download('sales_report_' . date('Ymd_His') . '.pdf');
    }

    public function exportExcel(Request $request)
    {
        $query = Sale::with(['user', 'saleItems.product']);

        if ($request->filled('date_from')) {
            $query->where('sale_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('sale_date', '<=', $request->date_to);
        }
        if ($request->filled('customer_id')) {
            $query->where('user_id', $request->customer_id);
        }
        if ($request->filled('product_id')) {
            $query->whereHas('saleItems', function ($q) use ($request) {
                $q->where('product_id', $request->product_id);
            });
        }

        $sales = $query->orderBy('sale_date', 'desc')->get();

        return Excel::download(new SalesReportExport($sales), 'sales_report_' . date('Ymd_His') . '.xlsx');
    }
}
