<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('coffee_geographical_indications', function (Blueprint $table) {
            $table->id();
            $table->string('idg_number', 30)->unique();
            $table->string('product_name', 200);
            $table->string('species', 100);
            $table->string('district', 255);
            $table->string('province', 100);
            $table->unsignedSmallInteger('registration_year');
            $table->string('atlas_status', 100);
            $table->foreignId('coffee_region_id')
                ->nullable()
                ->constrained('coffee_regions')
                ->nullOnDelete();
            $table->timestamps();

            $table->index(['province', 'species', 'registration_year'], 'cgi_prov_species_year_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coffee_geographical_indications');
    }
};
