<?php

namespace App\Console\Commands;

use App\Services\CoffeeDatasetImporter;
use Illuminate\Console\Command;

class ImportCoffeeDatasetCommand extends Command
{
    protected $signature = 'kopikirlah:import-dataset';

    protected $description = 'Impor ulang dataset 25 Daerah Kopi dan 44 Indikasi Geografis Indonesia secara idempoten tanpa duplikasi.';

    public function handle(CoffeeDatasetImporter $importer): int
    {
        $counts = $importer->import();

        $this->info("Impor selesai: {$counts['regions']} daerah kopi dan {$counts['geographical_indications']} indikasi geografis tersimpan.");

        return self::SUCCESS;
    }
}
