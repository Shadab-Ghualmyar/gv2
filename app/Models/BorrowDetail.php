<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class BorrowDetail extends Model { protected $fillable=['borrow_id','product_id','quantity','returned_quantity','unit','base_factor','unit_price']; public function product(){return $this->belongsTo(Product::class);} }
