<?php

namespace App\Services;

use App\Models\CoffeeGeographicalIndication;
use App\Models\CoffeeRegion;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class CoffeeDatasetImporter
{
    /**
     * Pemetaan eksplisit No. IDG ke Nomor Daerah Kopi (1-25) berdasarkan kecocokan geografis & nama pada dataset.
     * Entri IG di luar 25 kawasan kurasi dibiarkan null (tidak dipaksakan).
     *
     * @var array<string, int>
     */
    private const IDG_TO_REGION_NUMBER = [
        'IDG000000001' => 17, // Kopi Arabika Kintamani Bali -> Kintamani
        'IDG000000005' => 1,  // Kopi Arabika Gayo -> Gayo
        'IDG000000012' => 18, // Kopi Arabika Flores Bajawa -> Bajawa
        'IDG000000019' => 21, // Kopi Arabika Kalosi Enrekang -> Enrekang
        'IDG000000022' => 11, // Kopi Arabika Java Preanger -> Preanger
        'IDG000000023' => 13, // Kopi Arabika Java Ijen-Raung -> Ijen
        'IDG000000029' => 7,  // Kopi Liberika Rangsang Meranti -> Rangsang Meranti
        'IDG000000030' => 9,  // Kopi Robusta Lampung Barat -> Lampung
        'IDG000000032' => 20, // Kopi Arabika Toraja -> Toraja
        'IDG000000036' => 19, // Kopi Robusta Flores Manggarai -> Manggarai
        'IDG000000037' => 6,  // Kopi Liberika Tungkal Komposit -> Tungkal Jambi
        'IDG000000038' => 8,  // Kopi Robusta Semendo -> Semendo
        'IDG000000047' => 2,  // Kopi Arabika Sumatera Mandailing -> Mandailing
        'IDG000000049' => 12, // Kopi Robusta Temanggung -> Temanggung
        'IDG000000050' => 12, // Kopi Arabika Sindoro-Sumbing (Temanggung, Wonosobo) -> Temanggung
        'IDG000000055' => 5,  // Kopi Arabika Sumatera Koerintji -> Kerinci
        'IDG000000059' => 25, // Kopi Arabika Baliem Wamena -> Papua (Baliem–Wamena)
        'IDG000000067' => 19, // Kopi Arabika Flores Manggarai -> Manggarai
        'IDG000000072' => 4,  // Kopi Arabika Minang Solok -> Solok
        'IDG000000076' => 9,  // Kopi Robusta Tanggamus -> Lampung
        'IDG000000093' => 23, // Kopi Arabika Bantaeng -> Bantaeng
        'IDG000000098' => 12, // Kopi Arabika Java Sindoro (Temanggung, Wonosobo) -> Temanggung
        'IDG000000135' => 16, // Kopi Liberika Kayong Utara -> Kayong Utara
        'IDG000000139' => 15, // Kopi Excelsa Wonosalam Jombang -> Wonosalam
        'IDG000000140' => 20, // Kopi Arabika Pulu Pulu Toraja Utara -> Toraja
    ];

    /**
     * Jalankan proses impor idempoten untuk 25 daerah kopi dan 44 entri indikasi geografis.
     *
     * @return array{regions: int, geographical_indications: int}
     */
    public function import(): array
    {
        $regionsPath = database_path('data/coffee_regions.json');
        $igsPath = database_path('data/coffee_geographical_indications.json');

        if (! file_exists($regionsPath) || ! file_exists($igsPath)) {
            throw new RuntimeException('File sumber dataset JSON tidak ditemukan di database/data/.');
        }

        $regionsData = json_decode(file_get_contents($regionsPath), true, 512, JSON_THROW_ON_ERROR);
        $igsData = json_decode(file_get_contents($igsPath), true, 512, JSON_THROW_ON_ERROR);

        return DB::transaction(function () use ($regionsData, $igsData): array {
            $regionIdByNumber = [];

            foreach ($regionsData as $row) {
                $region = CoffeeRegion::updateOrCreate(
                    ['region_number' => $row['region_number']],
                    [
                        'kawasan' => $row['kawasan'],
                        'name' => $row['name'],
                        'coffee_type' => $row['coffee_type'],
                        'harvest_area' => $row['harvest_area'],
                        'province' => $row['province'],
                        'notes' => $row['notes'] ?? null,
                    ]
                );
                $regionIdByNumber[$region->region_number] = $region->id;
            }

            foreach ($igsData as $row) {
                $mappedRegionNumber = self::IDG_TO_REGION_NUMBER[$row['idg_number']] ?? null;
                $regionId = $mappedRegionNumber !== null ? ($regionIdByNumber[$mappedRegionNumber] ?? null) : null;

                CoffeeGeographicalIndication::updateOrCreate(
                    ['idg_number' => $row['idg_number']],
                    [
                        'product_name' => $row['product_name'],
                        'species' => $row['species'],
                        'district' => $row['district'],
                        'province' => $row['province'],
                        'registration_year' => $row['registration_year'],
                        'atlas_status' => $row['atlas_status'],
                        'coffee_region_id' => $regionId,
                    ]
                );
            }

            return [
                'regions' => CoffeeRegion::count(),
                'geographical_indications' => CoffeeGeographicalIndication::count(),
            ];
        });
    }
}
