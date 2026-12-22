<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void { Schema::create('borrow_payments', function(Blueprint $table) {
        $table->id();
        $table->foreignId('borrow_id')->constrained()->cascadeOnDelete();
        $table->decimal('amount',14,2);
        $table->date('payment_date');
        $table->text('notes')->nullable();
        $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
        $table->timestamps();
        $table->index(['borrow_id','payment_date']);
    }); }
    public function down(): void { Schema::dropIfExists('borrow_payments'); }
};
