<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up(): void { Schema::create('borrow_details', function(Blueprint $t){$t->id();$t->foreignId('borrow_id')->constrained()->cascadeOnDelete();$t->foreignId('product_id')->constrained()->restrictOnDelete();$t->decimal('quantity',14,3);$t->decimal('returned_quantity',14,3)->default(0);$t->string('unit',40);$t->decimal('base_factor',14,3);$t->decimal('unit_price',14,2);$t->timestamps();}); } public function down(): void { Schema::dropIfExists('borrow_details'); } };
