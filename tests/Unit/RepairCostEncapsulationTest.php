<?php

namespace Tests\Unit;

use App\Domain\Cost\MaterialItem;
use App\Domain\Cost\RepairCost;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class RepairCostEncapsulationTest extends TestCase
{
    public function test_material_item_encapsulates_attributes_and_computes_subtotal(): void
    {
        $item = new MaterialItem('Replacement Bulb', 4, 15.50, 'pcs');

        $this->assertEquals('Replacement Bulb', $item->getName());
        $this->assertEquals(4, $item->getQuantity());
        $this->assertEquals(15.50, $item->getUnitCost());
        $this->assertEquals('pcs', $item->getUnit());
        $this->assertEquals(62.00, $item->getSubtotal()); // 4 * 15.50
    }

    public function test_material_item_rejects_negative_quantity(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new MaterialItem('Faulty Item', -2, 10.00);
    }

    public function test_material_item_rejects_negative_unit_cost(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new MaterialItem('Faulty Item', 1, -5.00);
    }

    public function test_repair_cost_encapsulates_state_and_calculates_total_correctly(): void
    {
        $cost = new RepairCost(laborCost: 100.00, materialCost: 200.00, contingencyRate: 0.10);

        $this->assertEquals(100.00, $cost->getLaborCost());
        $this->assertEquals(200.00, $cost->getMaterialCost());
        $this->assertEquals(300.00, $cost->calculateSubtotal());
        $this->assertEquals(30.00, $cost->calculateContingencyAmount()); // 10% of 300
        $this->assertEquals(330.00, $cost->calculateTotalCost()); // 300 + 30
    }

    public function test_repair_cost_rejects_negative_labor_cost(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $cost = new RepairCost();
        $cost->setLaborCost(-25.00);
    }

    public function test_repair_cost_rejects_negative_material_cost(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $cost = new RepairCost();
        $cost->setMaterialCost(-10.00);
    }

    public function test_repair_cost_rejects_negative_contingency_rate(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $cost = new RepairCost();
        $cost->setContingencyRate(-0.05);
    }

    public function test_repair_cost_aggregates_material_items_and_updates_material_cost(): void
    {
        $cost = new RepairCost(laborCost: 50.00, contingencyRate: 0.05);
        $item1 = new MaterialItem('Screw Pack', 2, 5.00); // 10.00
        $item2 = new MaterialItem('Hinge', 1, 25.00);     // 25.00

        $cost->addMaterialItem($item1);
        $cost->addMaterialItem($item2);

        $this->assertCount(2, $cost->getMaterials());
        $this->assertEquals(35.00, $cost->getMaterialCost());
        $this->assertEquals(85.00, $cost->calculateSubtotal()); // 50 labor + 35 material
        $this->assertEquals(4.25, $cost->calculateContingencyAmount()); // 5% of 85
        $this->assertEquals(89.25, $cost->calculateTotalCost()); // 85 + 4.25
    }
}
