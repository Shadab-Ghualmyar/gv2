<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up(): void { Schema::create('payments', function(Blueprint $t){$t->id();$t->foreignId('customer_id')->nullable()->constrained()->nullOnDelete();$t->foreignId('sale_id')->nullable()->constrained()->nullOnDelete();$t->string('payment_type')->default('received');$t->decimal('amount',14,2);$t->date('payment_date');$t->text('notes')->nullable();$t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();$t->timestamps();}); } public function down(): void { Schema::dropIfExists('payments'); } };
