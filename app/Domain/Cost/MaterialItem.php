<?php

namespace App\Domain\Cost;

use InvalidArgumentException;


class MaterialItem
{
    private string $name;
    private float $quantity;
    private string $unit;
    private float $unitCost;

    public function __construct(string $name, float $quantity, float $unitCost, string $unit = 'pcs')
    {
        $this->setName($name);
        $this->setQuantity($quantity);
        $this->setUnitCost($unitCost);
        $this->unit = trim($unit) !== '' ? trim($unit) : 'pcs';
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): self
    {
        $trimmed = trim($name);
        if ($trimmed === '') {
            throw new InvalidArgumentException('Material name cannot be empty.');
        }
        $this->name = $trimmed;
        return $this;
    }

    public function getQuantity(): float
    {
        return $this->quantity;
    }

    public function setQuantity(float $quantity): self
    {
        if ($quantity <= 0) {
            throw new InvalidArgumentException('Material quantity must be greater than zero.');
        }
        $this->quantity = round($quantity, 2);
        return $this;
    }

    public function getUnit(): string
    {
        return $this->unit;
    }

    public function setUnit(string $unit): self
    {
        $this->unit = trim($unit);
        return $this;
    }

    public function getUnitCost(): float
    {
        return $this->unitCost;
    }

    public function setUnitCost(float $unitCost): self
    {
        if ($unitCost < 0) {
            throw new InvalidArgumentException('Unit cost cannot be negative.');
        }
        $this->unitCost = round($unitCost, 2);
        return $this;
    }

    public function getSubtotal(): float
    {
        return round($this->quantity * $this->unitCost, 2);
    }

    public function toArray(): array
    {
        return [
            'material_name' => $this->name,
            'quantity' => $this->quantity,
            'unit' => $this->unit,
            'unit_cost' => $this->unitCost,
            'total_cost' => $this->getSubtotal(),
        ];
    }
}
