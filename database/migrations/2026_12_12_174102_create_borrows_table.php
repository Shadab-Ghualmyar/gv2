<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up(): void { Schema::create('borrows', function(Blueprint $t){$t->id();$t->foreignId('customer_id')->constrained()->restrictOnDelete();$t->date('borrow_date');$t->date('due_date')->nullable();$t->decimal('total',14,2)->default(0);$t->text('notes')->nullable();$t->string('status')->default('open');$t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();$t->timestamps();}); } public function down(): void { Schema::dropIfExists('borrows'); } };
