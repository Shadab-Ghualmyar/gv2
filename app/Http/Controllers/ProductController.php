<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\PurchaseUnit;
use App\Models\SellingUnit;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index(Request $r)
    {
        $products = Product::with(['purchaseUnit', 'sellingUnit'])
            ->when($r->q, fn($q) => $q->where(function($query) use ($r) {
                $query->where('name', 'like', '%'.$r->q.'%')
                    ->orWhere('sku', 'like', '%'.$r->q.'%');
            }))
            ->latest()->paginate(15)->withQueryString();

        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create', [
            'product' => new Product,
            'purchaseUnits' => PurchaseUnit::orderBy('name')->get(),
            'sellingUnits' => SellingUnit::orderBy('name')->get(),
        ]);
    }

    public function store(Request $r)
    {
        $data = $this->validated($r);
        $p = Product::create($data);

        if ($p->stock > 0) {
            $p->movements()->create([
                'movement_type' => 'opening', 'quantity' => $p->stock,
                'stock_after' => $p->stock, 'notes' => 'Opening balance',
                'user_id' => auth()->id()
            ]);
        }

        return $r->expectsJson()
            ? response()->json(['success' => true, 'message' => __('Product created successfully.')])
            : redirect()->route('products.index')->with('success', 'Product created successfully.');
    }

    public function edit(Product $product)
    {
        $product->load(['purchaseUnit', 'sellingUnit']);
        return view('products.create', [
            'product' => $product,
            'purchaseUnits' => PurchaseUnit::orderBy('name')->get(),
            'sellingUnits' => SellingUnit::orderBy('name')->get(),
        ]);
    }

    public function update(Request $r, Product $product)
    {
        $data = $this->validated($r, $product->id);
        $data['stock'] = $product->stock;

        $hasHistory = (float)$product->stock > 0
            || $product->purchaseDetails()->exists()
            || $product->saleDetails()->exists()
            || $product->borrowDetails()->exists();

        if ($hasHistory && (
            (float)$data['purchase_unit_factor'] !== (float)$product->purchase_unit_factor
            || (float)$data['selling_unit_factor'] !== (float)$product->selling_unit_factor
            || (int)$data['purchase_unit_id'] !== (int)$product->purchase_unit_id
            || (int)$data['selling_unit_id'] !== (int)$product->selling_unit_id
        )) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'purchase_unit_id' => __('Unit names and conversion factors cannot be changed after this product has transaction history.')
            ]);
        }

        $product->update($data);
        return $r->expectsJson()
            ? response()->json(['success' => true, 'message' => __('Product updated successfully.')])
            : redirect()->route('products.index')->with('success', 'Product updated successfully.');
    }

    public function show(Product $product)
    {
        $product->load(['purchaseUnit', 'sellingUnit']);
        $movements = $product->movements()->latest()->paginate(15);
        return view('products.show', compact('product', 'movements'));
    }

    public function destroy(Request $request, Product $product)
    {
       
        if ($product->stock > 0 || $product->purchaseDetails()->exists()
            || $product->saleDetails()->exists() || $product->borrowDetails()->exists()) {
            $message = __('This product has stock or transaction history and cannot be deleted.');
            return $request->expectsJson()
                ? response()->json(['success' => false, 'message' => $message], 422)
                : back()->with('error', $message);
        }

        $product->delete();
        return $request->expectsJson()
            ? response()->json(['success' => true, 'message' => __('Product deleted successfully.')])
            : back()->with('success', 'Product deleted.');
    }

    public function storePurchaseUnit(Request $request)
    {
        $data = $request->validate(['name' => 'required|string|max:60|unique:purchase_units,name']);
        $unit = PurchaseUnit::create($data);
        return response()->json(['success' => true, 'unit' => ['id' => $unit->id, 'name' => $unit->name]]);
    }

    public function storeSellingUnit(Request $request)
    {
        $data = $request->validate(['name' => 'required|string|max:60|unique:selling_units,name']);
        $unit = SellingUnit::create($data);
        return response()->json(['success' => true, 'unit' => ['id' => $unit->id, 'name' => $unit->name]]);
    }

    private function validated(Request $r, $id = null)
    {
        $data = $r->validate([
            'name' => 'required|string|max:190',
            'sku' => ['nullable', 'string', 'max:100', Rule::unique('products', 'sku')->ignore($id)],
            'description' => 'nullable|string',
            'purchase_unit_id' => 'required|exists:purchase_units,id',
            'purchase_unit_factor' => 'required|numeric|min:0.001',
            'selling_unit_id' => 'required|exists:selling_units,id',
            'selling_unit_factor' => 'required|numeric|min:0.001',
            'purchase_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'purchase_unit_selling_price' => 'required|numeric|min:0',
            'stock' => 'required|numeric|min:0',
            'low_stock' => 'required|numeric|min:0',
            'is_active' => 'nullable|boolean',
        ]);
        $data['is_active'] = $r->boolean('is_active');
        return $data;
    }
}
