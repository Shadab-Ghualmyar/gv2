<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class BorrowPayment extends Model
{
    protected $fillable=['borrow_id','amount','payment_date','notes','user_id'];
    protected $casts=['payment_date'=>'date'];
    public function borrow(){return $this->belongsTo(Borrow::class);}
}
