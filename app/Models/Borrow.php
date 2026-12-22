<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Borrow extends Model
{
    protected $fillable=['customer_id','borrow_date','due_date','total','notes','status','user_id'];
    protected $casts=['borrow_date'=>'date','due_date'=>'date'];
    public function details(){return $this->hasMany(BorrowDetail::class);}
    public function customer(){return $this->belongsTo(Customer::class);}
    public function payments(){return $this->hasMany(BorrowPayment::class);}
    public function getPaidAmountAttribute(){return (float)$this->payments()->sum('amount');}
    public function getOutstandingAmountAttribute(){return max(0,(float)$this->total-$this->paid_amount);}
    public function refreshPaymentStatus(): void {
        $paid=(float)$this->payments()->sum('amount');
        $status=((float)$this->total <= 0.00001 || $paid + 0.00001 >= (float)$this->total) ? 'paid' : ($paid <= 0 ? 'unpaid' : 'partially_paid');
        $this->update(['status'=>$status]);
    }
}
