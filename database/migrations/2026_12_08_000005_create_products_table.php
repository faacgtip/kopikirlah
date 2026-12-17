<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique();
            $table->string('name', 150);
            $table->string('origin', 100);
            $table->foreignId('coffee_region_id')
                ->nullable()
                ->constrained('coffee_regions')
                ->nullOnDelete();
            $table->foreignId('coffee_geographical_indication_id')
                ->nullable()
                ->constrained('coffee_geographical_indications')
                ->nullOnDelete();
            $table->enum('grade', ['Specialty', 'Premium', 'Komersial']);
            $table->enum('roast_level', ['Light', 'Medium', 'Dark'])->default('Medium');
            $table->integer('size_gram')->default(250);
            $table->decimal('price', 12, 2);
            $table->text('description')->nullable();
            $table->string('image', 255);
            $table->foreignId('batch_id')
                ->nullable()
                ->constrained('batches')
                ->nullOnDelete();
            $table->integer('stock')->default(20);
            $table->string('category', 50)->default('Single Origin');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
