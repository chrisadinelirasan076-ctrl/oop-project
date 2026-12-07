<?php

namespace App\Domain\Cost;

use InvalidArgumentException;

/**
 * Domain entity demonstrating ENCAPSULATION.
 *
 * Encapsulation:
 * 1. Data Hiding: Internal state ($materialCost, $laborCost, $contingencyRate, $materials)
 *    is strictly private. External classes cannot modify these properties directly.
 * 2. Controlled Access & Validation: All mutations pass through public setter methods
 *    that enforce domain business rules (rejecting negative numbers, validating ranges).
 * 3. Self-Contained Calculation: Total calculation and tax/contingency computations are
 *    handled internally, ensuring data integrity across the maintenance cost module.
 */
class RepairCost
{
    private float $materialCost;
    private float $laborCost;
    private float $contingencyRate;
    /** @var MaterialItem[] */
    private array $materials = [];

    public function __construct(float $materialCost = 0.0, float $laborCost = 0.0, float $contingencyRate = 0.0)
    {
        $this->setMaterialCost($materialCost);
        $this->setLaborCost($laborCost);
        $this->setContingencyRate($contingencyRate);
    }

    public function getMaterialCost(): float
    {
        return $this->materialCost;
    }

    public function setMaterialCost(float $cost): self
    {
        if ($cost < 0) {
            throw new InvalidArgumentException('Material cost cannot be negative. Given: '.$cost);
        }
        $this->materialCost = round($cost, 2);
        return $this;
    }

    public function getLaborCost(): float
    {
        return $this->laborCost;
    }

    public function setLaborCost(float $cost): self
    {
        if ($cost < 0) {
            throw new InvalidArgumentException('Labor cost cannot be negative. Given: '.$cost);
        }
        $this->laborCost = round($cost, 2);
        return $this;
    }

    public function getContingencyRate(): float
    {
        return $this->contingencyRate;
    }

    public function setContingencyRate(float $rate): self
    {
        if ($rate < 0.0 || $rate > 1.0) {
            throw new InvalidArgumentException('Contingency rate must be between 0.0 and 1.0 (0% to 100%). Given: '.$rate);
        }
        $this->contingencyRate = round($rate, 4);
        return $this;
    }

    public function addMaterial(string $name, float $quantity, float $unitCost, string $unit = 'pcs'): self
    {
        $item = new MaterialItem($name, $quantity, $unitCost, $unit);
        return $this->addMaterialItem($item);
    }

    public function addMaterialItem(MaterialItem $item): self
    {
        $this->materials[] = $item;
        $this->recalculateMaterialCostFromItems();
        return $this;
    }

    /**
     * @return MaterialItem[]
     */
    public function getMaterials(): array
    {
        return $this->materials;
    }

    private function recalculateMaterialCostFromItems(): void
    {
        $total = 0.0;
        foreach ($this->materials as $material) {
            $total += $material->getSubtotal();
        }
        $this->materialCost = round($total, 2);
    }

    public function getSubtotal(): float
    {
        return round($this->materialCost + $this->laborCost, 2);
    }

    public function calculateSubtotal(): float
    {
        return $this->getSubtotal();
    }

    public function getContingencyAmount(): float
    {
        return round($this->getSubtotal() * $this->contingencyRate, 2);
    }

    public function calculateContingencyAmount(): float
    {
        return $this->getContingencyAmount();
    }

    public function getTotalCost(): float
    {
        return round($this->getSubtotal() + $this->getContingencyAmount(), 2);
    }

    public function calculateTotalCost(): float
    {
        return $this->getTotalCost();
    }

    public function toArray(): array
    {
        return [
            'material_cost' => $this->materialCost,
            'labor_cost' => $this->laborCost,
            'subtotal' => $this->getSubtotal(),
            'contingency_rate' => $this->contingencyRate,
            'contingency_amount' => $this->getContingencyAmount(),
            'total_cost' => $this->getTotalCost(),
            'materials' => array_map(fn (MaterialItem $item) => $item->toArray(), $this->materials),
        ];
    }
}
