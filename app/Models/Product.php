<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'sku',
        'description',
        'purchase_unit_id',
        'purchase_unit_factor',
        'selling_unit_id',
        'selling_unit_factor',
        'purchase_price',
        'selling_price',
        'purchase_unit_selling_price',
        'stock',
        'low_stock',
        'is_active'
    ];

    // Relationships
    public function purchaseUnitRelation()
    {
        return $this->belongsTo(PurchaseUnit::class, 'purchase_unit_id');
    }

    public function sellingUnitRelation()
    {
        return $this->belongsTo(SellingUnit::class, 'selling_unit_id');
    }

    // Accessors
    public function getPurchaseUnitAttribute()
    {
        return $this->purchaseUnitRelation?->name ?? '';
    }

    public function getSellingUnitAttribute()
    {
        return $this->sellingUnitRelation?->name ?? '';
    }

    // Other relationships
    public function movements()
    {
        return $this->hasMany(StockMovement::class);
    }

    public function purchaseDetails()
    {
        return $this->hasMany(PurchaseDetail::class);
    }

    public function saleDetails()
    {
        return $this->hasMany(SaleDetail::class);
    }

    public function borrowDetails()
    {
        return $this->hasMany(BorrowDetail::class);
    }
}
