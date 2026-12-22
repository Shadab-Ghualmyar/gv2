<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Purchase extends Model { protected $fillable=['supplier_id','invoice_no','purchase_date','total','notes','user_id']; protected $casts=['purchase_date'=>'date']; public function details(){return $this->hasMany(PurchaseDetail::class);} public function supplier(){return $this->belongsTo(Supplier::class);} }
