<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('batches', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique();
            $table->string('origin', 100);
            $table->foreignId('coffee_region_id')
                ->nullable()
                ->constrained('coffee_regions')
                ->nullOnDelete();
            $table->decimal('green_kg', 10, 2);
            $table->date('harvest_date');
            $table->decimal('buy_price_per_kg', 12, 2)->default(60000);
            $table->decimal('cupping_aroma', 4, 2)->default(8.00);
            $table->decimal('cupping_flavor', 4, 2)->default(8.00);
            $table->decimal('cupping_aftertaste', 4, 2)->default(8.00);
            $table->decimal('cupping_acidity', 4, 2)->default(8.00);
            $table->decimal('cupping_body', 4, 2)->default(8.00);
            $table->decimal('cupping_balance', 4, 2)->default(8.00);
            $table->decimal('cupping_score', 5, 2);
            $table->enum('grade', ['Specialty', 'Premium', 'Komersial']);
            $table->enum('roast_level', ['Light', 'Medium', 'Dark'])->default('Medium');
            $table->decimal('roast_loss_pct', 5, 2)->default(15.00);
            $table->decimal('roasted_kg', 10, 2);
            $table->decimal('remaining_kg', 10, 2);
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('batches');
    }
};
