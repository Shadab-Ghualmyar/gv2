<?php
namespace App\Http\Controllers;

use App\Models\{Borrow, BorrowDetail, BorrowPayment, Product, Customer, CapitalTransaction};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BorrowController extends Controller
{
    public function index()
    {
        $borrows = Borrow::with(['customer','payments'])->latest()->paginate(15);
        return view('borrows.index', compact('borrows'));
    }

    public function create()
    {
        return view('borrows.create', [
            'products'=>Product::with(['purchaseUnit','sellingUnit'])->where('is_active',1)->orderBy('name')->get(),
            'customers'=>Customer::orderBy('name')->get()
        ]);
    }

    public function store(Request $r)
    {
        $d=$r->validate([
            'customer_id'=>'required|exists:customers,id','borrow_date'=>'required|date',
            'due_date'=>'nullable|date|after_or_equal:borrow_date','notes'=>'nullable|string',
            'items'=>'required|array|min:1','items.*.product_id'=>'required|exists:products,id',
            'items.*.quantity'=>'required|numeric|min:0.001'
        ]);
        DB::transaction(function()use($d){
            $borrow=Borrow::create([
                'customer_id'=>$d['customer_id'],'borrow_date'=>$d['borrow_date'],
                'due_date'=>$d['due_date']??null,'notes'=>$d['notes']??null,
                'user_id'=>auth()->id(),'status'=>'unpaid'
            ]);
            $total=0;
            foreach($d['items'] as $i){
                $p=Product::lockForUpdate()->findOrFail($i['product_id']);
                $base=$i['quantity']*$p->selling_unit_factor;
                if($p->stock<$base) throw ValidationException::withMessages(['items'=>'Insufficient stock for '.$p->name]);
                $borrow->details()->create([
                    'product_id'=>$p->id,'quantity'=>$i['quantity'],'returned_quantity'=>0,
                    'unit'=>$p->selling_unit,'base_factor'=>$p->selling_unit_factor,'unit_price'=>$p->selling_price
                ]);
                $p->stock-=$base; $p->save();
                $p->movements()->create(['movement_type'=>'borrow','quantity'=>-$base,'stock_after'=>$p->stock,'reference_type'=>'borrow','reference_id'=>$borrow->id,'user_id'=>auth()->id()]);
                $total+=$i['quantity']*$p->selling_price;
            }
            $borrow->update(['total'=>$total]);
        });
        return $r->expectsJson()?response()->json(['success'=>true,'message'=>__('Borrow record saved successfully.')]):redirect()->route('borrows.index')->with('success','Borrow record saved.');
    }

    public function show(Borrow $borrow)
    {
        $borrow->load(['customer','details.product','payments'=>fn($q)=>$q->orderBy('payment_date')->orderBy('id')]);
        return view('borrows.show',compact('borrow'));
    }

    public function returnItem(Request $request, Borrow $borrow, BorrowDetail $detail)
    {
        if ((int) $detail->borrow_id !== (int) $borrow->id) {
            abort(404);
        }

        $data = $request->validate([
            'quantity' => 'required|numeric|min:0.001',
            'notes' => 'nullable|string|max:1000',
        ]);

        DB::transaction(function () use ($borrow, $detail, $data) {
            $lockedBorrow = Borrow::lockForUpdate()->findOrFail($borrow->id);
            $lockedDetail = BorrowDetail::where('borrow_id', $borrow->id)
                ->lockForUpdate()->findOrFail($detail->id);
            $remaining = max(0, (float) $lockedDetail->quantity - (float) $lockedDetail->returned_quantity);
            if ((float) $data['quantity'] > $remaining + 0.00001) {
                throw ValidationException::withMessages([
                    'quantity' => __('Returned quantity cannot be greater than the remaining borrowed quantity.'),
                ]);
            }

            $returnValue = (float) $data['quantity'] * (float) $lockedDetail->unit_price;
            $paidAmount = (float) $lockedBorrow->payments()->sum('amount');
            $newBorrowTotal = max(0, (float) $lockedBorrow->total - $returnValue);
            if ($newBorrowTotal + 0.00001 < $paidAmount) {
                throw ValidationException::withMessages(['quantity' => __('This return would make the customer overpaid. Record the required refund before returning this item.')]);
            }

            $product = Product::lockForUpdate()->findOrFail($lockedDetail->product_id);
            $baseQuantity = round((float) $data['quantity'] * (float) $lockedDetail->base_factor, 3);
            $product->stock = round((float) $product->stock + $baseQuantity, 3);
            $product->save();

            $lockedDetail->returned_quantity = round((float) $lockedDetail->returned_quantity + (float) $data['quantity'], 3);
            $lockedDetail->save();
            $lockedBorrow->update(['total' => $newBorrowTotal]);
            $lockedBorrow->refreshPaymentStatus();

            $product->movements()->create([
                'movement_type' => 'borrow_return',
                'quantity' => $baseQuantity,
                'stock_after' => $product->stock,
                'reference_type' => 'borrow',
                'reference_id' => $borrow->id,
                'notes' => $data['notes'] ?? 'Returned borrowed product',
                'user_id' => auth()->id(),
            ]);
        });

        return $request->expectsJson()
            ? response()->json(['success' => true, 'message' => __('Borrowed product returned and stock updated.')])
            : redirect()->route('borrows.show', $borrow)->with('success', 'Borrowed product returned and stock updated.');
    }

    public function receivePayment(Request $r, Borrow $borrow)
    {
        $d=$r->validate([
            'amount'=>'required|numeric|min:0.01',
            'payment_date'=>'required|date',
            'notes'=>'nullable|string|max:2000'
        ]);
        DB::transaction(function() use($d,$borrow) {
            $locked=Borrow::lockForUpdate()->findOrFail($borrow->id);
            $alreadyPaid=(float)$locked->payments()->sum('amount');
            $remaining=max(0,(float)$locked->total-$alreadyPaid);
            if ((float)$d['amount'] > $remaining + 0.00001) {
                throw ValidationException::withMessages(['amount'=>'The received amount cannot be greater than the outstanding debt.']);
            }
            $payment=BorrowPayment::create([
                'borrow_id'=>$locked->id,'amount'=>$d['amount'],'payment_date'=>$d['payment_date'],
                'notes'=>$d['notes']??null,'user_id'=>auth()->id()
            ]);
            $locked->refreshPaymentStatus();
            CapitalTransaction::create([
                'type'=>'income','amount'=>$d['amount'],'transaction_date'=>$d['payment_date'],
                'description'=>'Borrow repayment - '.$locked->customer()->value('name'),
                'reference_type'=>'borrow_payment','reference_id'=>$payment->id,'user_id'=>auth()->id()
            ]);
        });
        return $r->expectsJson()?response()->json(['success'=>true,'message'=>__('Borrow repayment received and store capital updated.')]):redirect()->route('borrows.show',$borrow)->with('success','Borrow repayment received and store capital updated.');
    }
}
