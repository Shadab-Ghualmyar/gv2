<?php
namespace App\Http\Controllers;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
class StockAdjustmentController extends Controller {
 public function create(){ $products=Product::with(['purchaseUnit','sellingUnit'])->where('is_active',true)->orderBy('name')->get(); return view('stock-adjustments.create',compact('products')); }
 public function store(Request $request){
  $data=$request->validate(['product_id'=>'required|exists:products,id','adjustment_type'=>'required|in:lost,stolen,broken,damaged','quantity'=>'required|numeric|min:0.001','notes'=>'nullable|string']);
  DB::transaction(function()use($data){$product=Product::lockForUpdate()->findOrFail($data['product_id']);$base=$data['quantity']*$product->selling_unit_factor;if($product->stock<$base)throw ValidationException::withMessages(['quantity'=>'The adjustment quantity is greater than available stock.']);$product->stock-=$base;$product->save();$product->movements()->create(['movement_type'=>$data['adjustment_type'],'quantity'=>-$base,'stock_after'=>$product->stock,'notes'=>$data['notes']??null,'user_id'=>auth()->id()]);});
  return $request->expectsJson()?response()->json(['success'=>true,'message'=>__('Stock adjustment saved successfully.')]):redirect()->route('products.index')->with('success','Stock adjustment saved.');
 }
}
