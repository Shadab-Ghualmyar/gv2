<?php
namespace App\Http\Controllers;
use App\Models\CapitalTransaction;
use Illuminate\Http\Request;
class CapitalController extends Controller {
 public function index(){ $transactions=CapitalTransaction::latest('transaction_date')->latest()->paginate(20); $income=CapitalTransaction::whereIn('type',['opening','income'])->sum('amount'); $out=CapitalTransaction::whereIn('type',['expense','purchase','payment_out'])->sum('amount'); return view('capital.index',compact('transactions','income','out')); }
 public function store(Request $r){ $d=$r->validate(['amount'=>'required|numeric|min:0.01','transaction_date'=>'required|date','description'=>'nullable|string|max:255']); CapitalTransaction::create(['type'=>'opening','amount'=>$d['amount'],'transaction_date'=>$d['transaction_date'],'description'=>$d['description']??'Initial store capital','user_id'=>auth()->id()]); return $r->expectsJson()?response()->json(['success'=>true,'message'=>__('Initial capital added successfully.')]):back()->with('success','Initial capital added successfully.'); }
}
