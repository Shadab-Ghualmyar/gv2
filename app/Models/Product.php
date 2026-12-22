<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name', 'sku', 'description', 'purchase_unit_id', 'purchase_unit_factor',
        'selling_unit_id', 'selling_unit_factor', 'purchase_price', 'selling_price',
        'purchase_unit_selling_price', 'stock', 'low_stock', 'is_active'
    ];

    public function purchaseUnit() { return $this->belongsTo(PurchaseUnit::class); }
    public function sellingUnit() { return $this->belongsTo(SellingUnit::class); }

    // Keep the existing transaction screens/controllers compatible with unit names.
    public function getPurchaseUnitAttribute() { return $this->purchaseUnit?->name ?? ''; }
    public function getSellingUnitAttribute() { return $this->sellingUnit?->name ?? ''; }

    public function movements(){return $this->hasMany(StockMovement::class);}
    public function purchaseDetails(){return $this->hasMany(PurchaseDetail::class);}
    public function saleDetails(){return $this->hasMany(SaleDetail::class);}
    public function borrowDetails(){return $this->hasMany(BorrowDetail::class);}
}
