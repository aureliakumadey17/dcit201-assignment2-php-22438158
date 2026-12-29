<?php
declare(strict_types=1);

// Name: Aurelia Kumadey
// Student ID: 22438158
// Question 2: Inheritance

class Product{
    public function __construct(protected string $name, protected float $price, private string $sku) {}

    final public function getSku(): string {
        return $this->sku;
    }

    public function getPrice(): float{
        return $this->price;
    }

    public function getSummary(): string{
        return $this->name . " (" . $this->sku . ") - GHS " . ($this->price);
    }

    public function applyDiscount(float $percent): void{
        $this->price -= $this->price * ($percent / 100);
    }
}

class FoodItem extends Product{
    public function __construct(string $name, float $price, string $sku, private string $expiryDate) {
        parent::__construct($name, $price, $sku);

        $date = DateTime::createFromFormat('!Y-m-d', $expiryDate);

    }

    public function isExpired(string $today): bool{
        return $this->expiryDate < $today;
    }

    public function getSummary(): string{
        return parent::getSummary() . " | Expiry Date: " . $this->expiryDate;
    }
}

class ElectronicItem extends Product{
    public function __construct(string $name, float $price, string $sku, protected int $warrantyMonths) {
        parent::__construct($name, $price, $sku);
    }

    public function getSummary(): string{
        return parent::getSummary() . " | Warranty: " . $this->warrantyMonths . " months";
    }
}

class SmartPhone extends ElectronicItem
{
    public function __construct(string $name, float $price, string $sku, int $warrantyMonths,private int $storageGB) {
        parent::__construct($name, $price, $sku, $warrantyMonths);
    }

    public function getSummary(): string{
        return parent::getSummary() . " | Storage: " . $this->storageGB . "GB";
    }
}