<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void { Schema::create('sale_details', function(Blueprint $t){$t->id();$t->foreignId('sale_id')->constrained()->cascadeOnDelete();$t->foreignId('product_id')->constrained()->restrictOnDelete();$t->decimal('quantity',14,3);$t->string('unit',40);$t->decimal('base_quantity',14,3);$t->decimal('unit_price',14,2);$t->decimal('cost_per_base',14,4)->default(0);$t->decimal('subtotal',14,2);$t->decimal('profit',14,2)->default(0);$t->timestamps();}); }
 public function down(): void { Schema::dropIfExists('sale_details'); }
};
