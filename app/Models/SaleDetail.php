<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class SaleDetail extends Model { protected $fillable=['sale_id','product_id','quantity','unit','base_quantity','unit_price','cost_per_base','subtotal','profit']; public function product(){return $this->belongsTo(Product::class);} }
