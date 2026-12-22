<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up(): void { Schema::create('products', function(Blueprint $t){$t->id();$t->string('name');$t->string('sku')->nullable()->unique();$t->text('description')->nullable();$t->string('purchase_unit',40)->default('Piece');$t->decimal('purchase_unit_factor',14,3)->default(1);$t->string('selling_unit',40)->default('Piece');$t->decimal('selling_unit_factor',14,3)->default(1);$t->decimal('purchase_price',14,2)->default(0);$t->decimal('selling_price',14,2)->default(0);$t->decimal('purchase_unit_selling_price',14,2)->default(0);$t->decimal('stock',14,3)->default(0);$t->decimal('low_stock',14,3)->default(0);$t->boolean('is_active')->default(true);$t->timestamps();}); } public function down(): void { Schema::dropIfExists('products'); } };
