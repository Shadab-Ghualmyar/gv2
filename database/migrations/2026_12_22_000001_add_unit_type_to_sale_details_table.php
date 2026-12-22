<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('sale_details', function (Blueprint $table) {
            $table->string('unit_type', 20)->default('selling')->after('unit');
        });

        // Recover unambiguous historical purchase-unit rows. When both unit
        // names are identical, keep the safe default (selling); the old schema
        // did not store enough information to distinguish those transactions.
        DB::table('sale_details')
            ->join('products', 'sale_details.product_id', '=', 'products.id')
            ->join('purchase_units', 'purchase_units.id', '=', 'products.purchase_unit_id')
            ->join('selling_units', 'selling_units.id', '=', 'products.selling_unit_id')
            ->whereColumn('purchase_units.name', '!=', 'selling_units.name')
            ->whereColumn('sale_details.unit', 'purchase_units.name')
            ->update(['sale_details.unit_type' => 'purchase']);
    }

    public function down(): void
    {
        Schema::table('sale_details', function (Blueprint $table) {
            $table->dropColumn('unit_type');
        });
    }
};
