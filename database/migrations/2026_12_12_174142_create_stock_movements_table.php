<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up(): void { Schema::create('stock_movements', function(Blueprint $t){$t->id();$t->foreignId('product_id')->constrained()->cascadeOnDelete();$t->string('movement_type',40);$t->decimal('quantity',14,3);$t->decimal('stock_after',14,3);$t->string('reference_type')->nullable();$t->unsignedBigInteger('reference_id')->nullable();$t->text('notes')->nullable();$t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();$t->timestamps();}); } public function down(): void { Schema::dropIfExists('stock_movements'); } };
