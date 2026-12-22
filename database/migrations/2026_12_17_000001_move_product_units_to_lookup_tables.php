<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('purchase_units', function (Blueprint $table) {
            $table->id();
            $table->string('name', 60)->unique();
            $table->timestamps();
        });

        Schema::create('selling_units', function (Blueprint $table) {
            $table->id();
            $table->string('name', 60)->unique();
            $table->timestamps();
        });

        // Provide common starting options for a fresh installation.
        foreach (['Piece', 'Carton', 'Box', 'Pack', 'Dozen', 'Kg', 'Gram', 'Liter', 'Bottle', 'Bag'] as $name) {
            DB::table('purchase_units')->insertOrIgnore(['name' => $name, 'created_at' => now(), 'updated_at' => now()]);
        }
        foreach (['Piece', 'Box', 'Pack', 'Dozen', 'Kg', 'Gram', 'Liter', 'Bottle'] as $name) {
            DB::table('selling_units')->insertOrIgnore(['name' => $name, 'created_at' => now(), 'updated_at' => now()]);
        }

        // Migrate existing product unit names into their own lookup tables.
        foreach (DB::table('products')->select('purchase_unit')->distinct()->pluck('purchase_unit') as $name) {
            if ($name) DB::table('purchase_units')->insertOrIgnore(['name' => $name, 'created_at' => now(), 'updated_at' => now()]);
        }
        foreach (DB::table('products')->select('selling_unit')->distinct()->pluck('selling_unit') as $name) {
            if ($name) DB::table('selling_units')->insertOrIgnore(['name' => $name, 'created_at' => now(), 'updated_at' => now()]);
        }

        Schema::table('products', function (Blueprint $table) {
            $table->foreignId('purchase_unit_id')->nullable()->after('description')->constrained('purchase_units')->restrictOnDelete();
            $table->foreignId('selling_unit_id')->nullable()->after('purchase_unit_id')->constrained('selling_units')->restrictOnDelete();
        });

        DB::table('products')->orderBy('id')->get()->each(function ($product) {
            $purchaseId = DB::table('purchase_units')->where('name', $product->purchase_unit)->value('id');
            $sellingId = DB::table('selling_units')->where('name', $product->selling_unit)->value('id');
            DB::table('products')->where('id', $product->id)->update([
                'purchase_unit_id' => $purchaseId,
                'selling_unit_id' => $sellingId,
            ]);
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['purchase_unit', 'selling_unit']);
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('purchase_unit', 40)->nullable();
            $table->string('selling_unit', 40)->nullable();
        });

        DB::table('products')->orderBy('id')->get()->each(function ($product) {
            DB::table('products')->where('id', $product->id)->update([
                'purchase_unit' => DB::table('purchase_units')->where('id', $product->purchase_unit_id)->value('name') ?? 'Piece',
                'selling_unit' => DB::table('selling_units')->where('id', $product->selling_unit_id)->value('name') ?? 'Piece',
            ]);
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropForeign(['purchase_unit_id']);
            $table->dropForeign(['selling_unit_id']);
            $table->dropColumn(['purchase_unit_id', 'selling_unit_id']);
        });
        Schema::dropIfExists('selling_units');
        Schema::dropIfExists('purchase_units');
    }
};
