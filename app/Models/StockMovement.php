<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class StockMovement extends Model { protected $fillable=['product_id','movement_type','quantity','stock_after','reference_type','reference_id','notes','user_id']; public function product(){return $this->belongsTo(Product::class);} }
