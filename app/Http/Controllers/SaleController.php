<?php

namespace App\Http\Controllers;

use App\Models\{Sale, Product, Customer, Payment, CapitalTransaction, PurchaseUnit, SellingUnit};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SaleController extends Controller
{
    public function index(Request $r)
    {
        $sales = Sale::with('customer')->when($r->q, function ($q) use ($r) {
            $q->where('invoice_no', 'like', '%' . $r->q . '%')->orWhereHas('customer', fn($c) => $c->where('name', 'like', '%' . $r->q . '%'));
        })->latest('sale_date')->paginate(15)->withQueryString();
        return view('sales.index', compact('sales'));
    }
    public function create()
    {

        return view('sales.create', ['products' => Product::with(['purchaseUnitRelation', 'sellingUnitRelation'])->where('is_active', 1)->orderBy('name')->get(), 'customers' => Customer::orderBy('name')->get(), 'sale' => null]);
    }
    public function store(Request $r)
    {
        $d = $this->validated($r);
        $sale = null;
        DB::transaction(function () use ($d, &$sale) {
            $sale = Sale::create(['customer_id' => $d['customer_id'] ?? null, 'invoice_no' => 'INV-' . now()->format('YmdHis') . '-' . random_int(10, 99), 'sale_date' => $d['sale_date'], 'discount' => $d['discount'] ?? 0, 'paid' => 0, 'notes' => $d['notes'] ?? null, 'user_id' => auth()->id(), 'subtotal' => 0, 'total' => 0, 'profit' => 0]);
            $subtotal = 0;
            $profit = 0;
            foreach ($d['items'] as $item) {
                $p = Product::lockForUpdate()->findOrFail($item['product_id']);
                $factor = $item['unit_type'] === 'purchase' ? $p->purchase_unit_factor : $p->selling_unit_factor;
                $unit = $item['unit_type'] === 'purchase' ? $p->purchase_unit : $p->selling_unit;
                $unitPrice = $item['unit_type'] === 'purchase' ? $p->purchase_unit_selling_price : $p->selling_price;
                $base = round($item['quantity'] * $factor, 3);
                if ($p->stock + 0.0001 < $base) throw ValidationException::withMessages(['items' => 'Insufficient stock for ' . $p->name]);
                $line = $item['quantity'] * $unitPrice;
                $costBase = $p->purchase_unit_factor > 0 ? $p->purchase_price / $p->purchase_unit_factor : 0;
                $lineProfit = $line - ($base * $costBase);
                $sale->details()->create(['product_id' => $p->id, 'quantity' => $item['quantity'], 'unit' => $unit, 'base_quantity' => $base, 'unit_price' => $unitPrice, 'cost_per_base' => $costBase, 'subtotal' => $line, 'profit' => $lineProfit]);
                $p->stock -= $base;
                $p->save();
                $p->movements()->create(['movement_type' => 'sale', 'quantity' => -$base, 'stock_after' => $p->stock, 'reference_type' => 'sale', 'reference_id' => $sale->id, 'user_id' => auth()->id()]);
                $subtotal += $line;
                $profit += $lineProfit;
            }
            $discount = (float)($d['discount'] ?? 0);
            if ($discount > $subtotal + 0.00001) throw ValidationException::withMessages(['discount' => __('Discount cannot be greater than the sale subtotal.')]);
            $total = max(0, $subtotal - $discount);
            $paid = (float)($d['paid'] ?? 0);
            if ($paid > $total + 0.00001) throw ValidationException::withMessages(['paid' => __('Initial payment cannot be greater than the sale total.')]);
            $sale->update(['subtotal' => $subtotal, 'total' => $total, 'paid' => $paid, 'profit' => $profit - ($d['discount'] ?? 0)]);
            if ($paid > 0) {
                $payment = Payment::create(['customer_id' => $d['customer_id'] ?? null, 'sale_id' => $sale->id, 'payment_type' => 'received', 'amount' => $paid, 'payment_date' => $d['sale_date'], 'notes' => 'Payment received with sale invoice', 'user_id' => auth()->id()]);
                CapitalTransaction::create(['type' => 'income', 'amount' => $paid, 'transaction_date' => $d['sale_date'], 'description' => 'Sale payment ' . $sale->invoice_no, 'reference_type' => 'payment', 'reference_id' => $payment->id, 'user_id' => auth()->id()]);
            }
        });
        return $r->expectsJson() ? response()->json(['success' => true, 'message' => __('Sale completed successfully.')]) : redirect()->route('sales.show', $sale)->with('success', 'Sale completed successfully.');
    }
    public function edit(Sale $sale)
    {
        $sale->load('details');
        return view('sales.create', ['products' => Product::with(['purchaseUnitRelation', 'sellingUnitRelation'])->where('is_active', 1)->orderBy('name')->get(), 'customers' => Customer::orderBy('name')->get(), 'sale' => $sale]);
    }


    public function update(Request $r, Sale $sale)
    {
        $d = $this->validated($r);

        DB::transaction(function () use ($d, $sale) {

            // 1. Restore previous stock
            foreach ($sale->details as $old) {

                $p = Product::lockForUpdate()->findOrFail($old->product_id);

                $p->stock = round(
                    (float) $p->stock + (float) $old->base_quantity,
                    3
                );

                $p->save();

                $p->movements()->create([
                    'movement_type' => 'sale_edit_reversal',
                    'quantity' => (float) $old->base_quantity,
                    'stock_after' => $p->stock,
                    'reference_type' => 'sale',
                    'reference_id' => $sale->id,
                    'notes' => 'Reversal while editing sale',
                    'user_id' => auth()->id()
                ]);
            }

            // 2. Delete previous sale details
            $sale->details()->delete();

            $subtotal = 0;
            $totalCost = 0;
            $profit = 0;

            // 3. Recalculate sale items
            foreach ($d['items'] as $item) {

                $p = Product::lockForUpdate()->findOrFail($item['product_id']);

                $factor = $item['unit_type'] === 'purchase'
                    ? $p->purchase_unit_factor
                    : $p->selling_unit_factor;

                $unit = $item['unit_type'] === 'purchase'
                    ? $p->purchase_unit
                    : $p->selling_unit;

                $price = $item['unit_type'] === 'purchase'
                    ? $p->purchase_unit_selling_price
                    : $p->selling_price;

                // Convert quantity to base quantity
                $base = round((float) $item['quantity'] * $factor, 3);

                // Check stock
                if ($p->stock + 0.0001 < $base) {
                    throw ValidationException::withMessages([
                        'items' => 'Insufficient stock for ' . $p->name
                    ]);
                }

                // Calculate selling amount
                $line = (float) $item['quantity'] * $price;

                // Calculate cost per base unit
                $costPerBase = $p->purchase_unit_factor > 0
                    ? $p->purchase_price / $p->purchase_unit_factor
                    : 0;

                // Calculate total cost using updated quantity
                $itemTotalCost = $base * $costPerBase;

                // Calculate profit
                $itemProfit = $line - $itemTotalCost;

                // Create updated sale detail
                $sale->details()->create([
                    'product_id' => $p->id,
                    'quantity' => $item['quantity'],
                    'unit' => $unit,
                    'base_quantity' => $base,
                    'unit_price' => $price,
                    'cost_per_base' => $costPerBase,
                    'subtotal' => $line,
                    'profit' => $itemProfit
                ]);

                // Deduct stock
                $p->stock = round((float) $p->stock - $base, 3);
                $p->save();

                // Record stock movement
                $p->movements()->create([
                    'movement_type' => 'sale_update',
                    'quantity' => -$base,
                    'stock_after' => $p->stock,
                    'reference_type' => 'sale',
                    'reference_id' => $sale->id,
                    'user_id' => auth()->id()
                ]);

                $subtotal += $line;
                $totalCost += $itemTotalCost;
                $profit += $itemProfit;
            }

            // 4. Calculate discount and total
            $discount = (float) ($d['discount'] ?? 0);

            if ($discount > $subtotal + 0.00001) {
                throw ValidationException::withMessages([
                    'discount' => __('Discount cannot be greater than the sale subtotal.')
                ]);
            }

            $total = max(0, $subtotal - $discount);

            // 5. Automatically set paid amount equal to invoice total
            $paid = $total;

            // 6. Update sale
            $sale->update([
                'customer_id' => $d['customer_id'] ?? null,
                'sale_date' => $d['sale_date'],
                'subtotal' => $subtotal,
                'discount' => $discount,
                'total' => $total,
                'paid' => $paid,
                'profit' => $profit - $discount,
                'notes' => $d['notes'] ?? null
            ]);

            // 7. Synchronize existing received payments
            $payment = Payment::where('sale_id', $sale->id)
                ->where('payment_type', 'received')
                ->orderBy('id')
                ->first();

            if ($payment) {

                $oldAmount = (float) Payment::where('sale_id', $sale->id)
                    ->where('payment_type', 'received')
                    ->sum('amount');

                $payment->update([
                    'customer_id' => $d['customer_id'] ?? null,
                    'amount' => $paid,
                    'payment_date' => $d['sale_date']
                ]);

                // Remove additional received payment records
                Payment::where('sale_id', $sale->id)
                    ->where('payment_type', 'received')
                    ->where('id', '!=', $payment->id)
                    ->delete();

                // Synchronize capital transaction
                CapitalTransaction::where('reference_type', 'payment')
                    ->where('reference_id', $payment->id)
                    ->update([
                        'amount' => $paid,
                        'transaction_date' => $d['sale_date']
                    ]);
            } else if ($paid > 0) {

                $payment = Payment::create([
                    'customer_id' => $d['customer_id'] ?? null,
                    'sale_id' => $sale->id,
                    'payment_type' => 'received',
                    'amount' => $paid,
                    'payment_date' => $d['sale_date'],
                    'notes' => 'Payment synchronized with updated sale',
                    'user_id' => auth()->id()
                ]);

                CapitalTransaction::create([
                    'type' => 'income',
                    'amount' => $paid,
                    'transaction_date' => $d['sale_date'],
                    'description' => 'Sale payment ' . $sale->invoice_no,
                    'reference_type' => 'payment',
                    'reference_id' => $payment->id,
                    'user_id' => auth()->id()
                ]);
            }
        });

        return $r->expectsJson()
            ? response()->json([
                'success' => true,
                'message' => __('Sale updated and stock recalculated.')
            ])
            : redirect()
            ->route('sales.show', $sale)
            ->with('success', 'Sale updated and stock recalculated.');
    }

    public function show(Sale $sale)
    {
        $sale->load('customer', 'details.product');
        return view('sales.show', compact('sale'));
    }
    private function validated(Request $r)
    {
        return $r->validate(['customer_id' => 'nullable|exists:customers,id', 'sale_date' => 'required|date', 'discount' => 'nullable|numeric|min:0', 'paid' => 'nullable|numeric|min:0', 'notes' => 'nullable|string', 'items' => 'required|array|min:1', 'items.*.product_id' => 'required|exists:products,id', 'items.*.quantity' => 'required|numeric|min:0.001', 'items.*.unit_type' => 'required|in:selling,purchase']);
    }
}
