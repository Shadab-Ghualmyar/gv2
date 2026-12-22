<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class PurchaseDetail extends Model { protected $fillable=['purchase_id','product_id','quantity','unit','base_quantity','unit_cost','selling_price','subtotal']; public function product(){return $this->belongsTo(Product::class);} }
