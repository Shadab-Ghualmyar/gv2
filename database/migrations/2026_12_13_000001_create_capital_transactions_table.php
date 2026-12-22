<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void { Schema::create('capital_transactions', function (Blueprint $t) { $t->id(); $t->string('type',30); $t->decimal('amount',14,2); $t->date('transaction_date'); $t->string('description')->nullable(); $t->string('reference_type')->nullable(); $t->unsignedBigInteger('reference_id')->nullable(); $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); $t->timestamps(); $t->index(['transaction_date','type']); }); }
 public function down(): void { Schema::dropIfExists('capital_transactions'); }
};
