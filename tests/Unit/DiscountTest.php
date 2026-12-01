<?php

namespace Tests\Unit;

use App\Http\Controllers\BonusTestController;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class DiscountTest extends TestCase{
    
    public function test_calculate_rabbat_successfully() {
        
        $bonusCtrl = new BonusTestController();

        $price = $bonusCtrl->calculateRabbat(1000, 20);

        $this->assertEquals(800, $price);
    }

    public function test_calculate_rabbat_throws_invalid_exception() {
        
        $bonusCtrl = new BonusTestController();

        $this->expectException(InvalidArgumentException::class);

        $bonusCtrl->calculateRabbat(1000, 110);
    }
}
