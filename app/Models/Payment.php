<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Payment extends Model {protected $fillable=['customer_id','sale_id','payment_type','amount','payment_date','notes','user_id'];protected $casts=['payment_date'=>'date'];public function customer(){return $this->belongsTo(Customer::class);}public function sale(){return $this->belongsTo(Sale::class);}}
