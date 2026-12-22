<?php
namespace App\Http\Controllers;

use App\Models\{Payment, Customer, Sale, CapitalTransaction};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with('customer')->latest('payment_date')->paginate(15);
        return view('payments.index', compact('payments'));
    }

    public function create()
    {
        return view('payments.create', [
            'customers' => Customer::orderBy('name')->get(),
            'sales' => Sale::latest()->take(100)->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_id' => 'nullable|exists:customers,id',
            'sale_id' => 'nullable|exists:sales,id',
            'payment_type' => 'required|in:received,paid',
            'amount' => 'required|numeric|min:0.01',
            'payment_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        DB::transaction(function () use ($data) {
            $sale = null;
            if (!empty($data['sale_id'])) {
                if ($data['payment_type'] !== 'received') {
                    throw ValidationException::withMessages(['sale_id' => __('A sale can only be linked to a received payment.')]);
                }
                $sale = Sale::lockForUpdate()->findOrFail($data['sale_id']);
                $alreadyPaid = (float) Payment::where('sale_id', $sale->id)->where('payment_type', 'received')->sum('amount');
                $remaining = max(0, (float) $sale->total - $alreadyPaid);
                if ((float) $data['amount'] > $remaining + 0.00001) {
                    throw ValidationException::withMessages(['amount' => __('Payment cannot be greater than the outstanding sale balance.')]);
                }
                $data['customer_id'] = $sale->customer_id;
            }

            $data['user_id'] = auth()->id();
            $payment = Payment::create($data);
            if ($sale) {
                $sale->update(['paid' => $alreadyPaid + (float) $data['amount']]);
            }

            CapitalTransaction::create([
                'type' => $data['payment_type'] === 'received' ? 'income' : 'payment_out',
                'amount' => $data['amount'],
                'transaction_date' => $data['payment_date'],
                'description' => $data['notes'] ?? 'Payment ' . $data['payment_type'],
                'reference_type' => 'payment',
                'reference_id' => $payment->id,
                'user_id' => auth()->id(),
            ]);
        });

        return $request->expectsJson()
            ? response()->json(['success' => true, 'message' => __('Payment saved successfully.')])
            : redirect()->route('payments.index')->with('success', 'Payment saved.');
    }
}
