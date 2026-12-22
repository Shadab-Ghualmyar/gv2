<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up(): void { Schema::create('sales', function(Blueprint $t){$t->id();$t->foreignId('customer_id')->nullable()->constrained()->nullOnDelete();$t->string('invoice_no')->unique();$t->date('sale_date');$t->decimal('subtotal',14,2)->default(0);$t->decimal('discount',14,2)->default(0);$t->decimal('total',14,2)->default(0);$t->decimal('paid',14,2)->default(0);$t->decimal('profit',14,2)->default(0);$t->text('notes')->nullable();$t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();$t->timestamps();}); } public function down(): void { Schema::dropIfExists('sales'); } };
