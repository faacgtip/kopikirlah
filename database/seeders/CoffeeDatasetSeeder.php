<?php

namespace Database\Seeders;

use App\Services\CoffeeDatasetImporter;
use Illuminate\Database\Seeder;

class CoffeeDatasetSeeder extends Seeder
{
    public function run(CoffeeDatasetImporter $importer): void
    {
        $importer->import();
    }
}
