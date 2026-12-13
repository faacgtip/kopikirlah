<?php

namespace Tests\Unit;

use App\Services\CoffeeAgroService;
use PHPUnit\Framework\TestCase;

class CoffeeAgroServiceTest extends TestCase
{
    public function test_cupping_score_and_grade_calculation(): void
    {
        $scoreSpecialty = CoffeeAgroService::cuppingScore([8.8, 8.7, 8.5, 8.7, 8.6, 8.7]);
        $this->assertEquals(86.67, $scoreSpecialty);
        $this->assertEquals('Specialty', CoffeeAgroService::gradeFromScore($scoreSpecialty));

        $this->assertEquals('Premium', CoffeeAgroService::gradeFromScore(82.0));
        $this->assertEquals('Komersial', CoffeeAgroService::gradeFromScore(75.2));
    }

    public function test_roasted_weight_calculation(): void
    {
        $this->assertEquals(425.0, CoffeeAgroService::roastedWeight(500.0, 15.0));
        $this->assertEquals(294.0, CoffeeAgroService::roastedWeight(350.0, 16.0));
    }

    public function test_shipping_cost_calculation(): void
    {
        $this->assertEquals(15000, CoffeeAgroService::calculateShipping(500, 'Jawa'));
        $this->assertEquals(25000, CoffeeAgroService::calculateShipping(1500, 'Jawa'));
        $this->assertEquals(50000, CoffeeAgroService::calculateShipping(1000, 'Papua'));
    }
}
