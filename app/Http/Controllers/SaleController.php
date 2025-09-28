<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSaleRequest;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    // Show all sales with filters and pagination
    public function index(Request $request)
    {
      $query = Sale::with(['user', 'saleItems.product'])
                ->withSum('saleItems', DB::raw('(price * quantity) - discount'));

        // Filters
        if ($request->filled('customer_name')) {
            $query->whereHas('user', fn($q) => $q->where('name', 'like', '%'.$request->customer_name.'%'));
        }

        if ($request->filled('product_name')) {
            $query->whereHas('saleItems.product', fn($q) => $q->where('name', 'like', '%'.$request->product_name.'%'));
        }

        if ($request->filled('date_from')) {
            $query->where('sale_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->where('sale_date', '<=', $request->date_to);
        }

        $sales = $query->orderBy('sale_date', 'desc')->paginate(10);

        // Calculate total amount per page
        $pageTotal = $sales->sum('total');

        return view('sales.index', compact('sales', 'pageTotal'));
    }

    // Show create form
    public function create()
    {
        $customers = User::all();
        $products = Product::all();
        return view('sales.create', compact('customers', 'products'));
    }
private function calculateSaleTotal(array $items): float
    {
        $total = 0;
        foreach ($items as $item) {
            $quantity = $item['quantity'] ?? 0;
            $price = $item['price'] ?? 0;
            $discount = $item['discount'] ?? 0;
            $lineTotal = ($price * $quantity) - $discount;
            $total += $lineTotal;
        }
        return round($total, 2);
    }
    // Store sale via AJAX
    public function store(StoreSaleRequest $request)
    {
       $data = $request->validated();

        // Calculate total using local method
        $total = $this->calculateSaleTotal($data['items']);


        DB::beginTransaction();
        try {
            $sale = Sale::create([
                'user_id' => $data['user_id'],
                'sale_date' => $data['sale_date'],
                'total' => $total,
            ]);

            foreach ($data['items'] as $item) {
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'discount' => $item['discount'] ?? 0,
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Sale created successfully.',
                'sale_id' => $sale->id,
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to create sale. '.$e->getMessage(),
            ], 500);
        }
    }

    // Show soft deleted sales (Trash)
    public function trash()
    {
        $sales = Sale::onlyTrashed()->with('user')->paginate(10);
        return view('sales.trash', compact('sales'));
    }

    // Restore soft deleted sale
    public function restore($id)
    {
        $sale = Sale::onlyTrashed()->findOrFail($id);
        $sale->restore();

        // Also restore related sale items
        $sale->saleItems()->onlyTrashed()->restore();

        return redirect()->route('sales.trash')->with('success', 'Sale restored successfully.');
    }

    // Fetch product price dynamically for AJAX
    public function productPrice($productId)
    {
        $product = Product::find($productId);
        if ($product) {
            return response()->json(['price' => $product->price]);
        }
        return response()->json(['price' => 0], 404);
    }
    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            $sale = Sale::findOrFail($id);

            // Soft delete the sale (moves to trash)
            $sale->delete();

            // Also soft delete related sale items
            $sale->saleItems()->delete();

            DB::commit();

            return redirect()->route('sales.index')->with('success', 'Sale moved to trash successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('sales.index')->with('error', 'Failed to delete sale: ' . $e->getMessage());
        }
    }
}
