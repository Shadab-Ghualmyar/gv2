<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Sale extends Model
{
    protected $fillable = ['customer_id', 'invoice_no', 'sale_date', 'subtotal', 'discount', 'total', 'paid', 'profit', 'notes', 'user_id'];
    protected $casts = ['sale_date' => 'date'];
    public function details()
    {
        return $this->hasMany(SaleDetail::class);
    }
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}
