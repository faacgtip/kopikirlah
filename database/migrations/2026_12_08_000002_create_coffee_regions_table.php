<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('coffee_regions', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('region_number')->unique();
            $table->string('kawasan', 100);
            $table->string('name', 150);
            $table->string('coffee_type', 150);
            $table->string('harvest_area', 255);
            $table->string('province', 100);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['province', 'coffee_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coffee_regions');
    }
};
