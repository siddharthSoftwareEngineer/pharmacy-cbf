<?php

namespace Tests\Unit;

use App\Models\MedicineStock;
use PHPUnit\Framework\TestCase;

class MedicineStockStatusTest extends TestCase
{
    public function test_it_resolves_stock_statuses_accurately(): void
    {
        $this->assertSame('out_of_stock', MedicineStock::resolveStatus(0, 10));
        $this->assertSame('out_of_stock', MedicineStock::resolveStatus(-2, 10));
        $this->assertSame('low_stock', MedicineStock::resolveStatus(1, 10));
        $this->assertSame('low_stock', MedicineStock::resolveStatus(10, 10));
        $this->assertSame('in_stock', MedicineStock::resolveStatus(11, 10));
        $this->assertSame('in_stock', MedicineStock::resolveStatus(100, 15));
    }
}
