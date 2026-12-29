<?php
declare(strict_types=1);

/*
 * Name: Jacqueline Opoku Awuah
 * Student ID: 22493347
 * Question: 2 - Inheritance
 */

class Product
{
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku
    ) {
    }

    final public function getSku(): string
    {
        return $this->sku;
    }

    final public function getPrice(): float
    {
        return $this->price;
    }

    public function getSummary(): string
    {
        return sprintf("%s (%s) - GHS %.2f", $this->name, $this->sku, $this->price);
    }

    public function applyDiscount(float $percent): void
    {
        if ($percent < 0 || $percent > 100) {
            throw new InvalidArgumentException("Discount must be between 0 and 100 percent.");
        }

        $this->price -= $this->price * ($percent / 100);
    }
}

class FoodItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        private string $expiryDate
    ) {
        $date = DateTime::createFromFormat('!Y-m-d', $expiryDate);

        if (!$date || $date->format('Y-m-d') !== $expiryDate) {
            throw new InvalidArgumentException("Expiry date must use Y-m-d format.");
        }

        parent::__construct($name, $price, $sku);
    }

    public function isExpired(string $today): bool
    {
        $todayDate = new DateTimeImmutable($today);
        $expiry = new DateTimeImmutable($this->expiryDate);

        return $expiry < $todayDate;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " | Expires: " . $this->expiryDate;
    }
}

class ElectronicItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        protected int $warrantyMonths
    ) {
        parent::__construct($name, $price, $sku);
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " | Warranty: {$this->warrantyMonths} months";
    }
}

class SmartPhone extends ElectronicItem
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        private int $storageGB
    ) {
        parent::__construct($name, $price, $sku, $warrantyMonths);
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " | Storage: {$this->storageGB} GB";
    }
}

// -----------------------------
// Test program
// -----------------------------
echo "QUESTION 2: CAMPUS SHOP PRODUCTS\n";

$expiredFood = new FoodItem("Jasmine Rice 5kg", 120.00, "FD-001", "2025-11-30");
$freshFood = new FoodItem("Oat Biscuits", 35.50, "FD-002", "2027-06-30");
$electronic = new ElectronicItem("Wireless Headphones", 450.00, "EL-001", 12);
$phone = new SmartPhone("Nova Smartphone", 2500.00, "PH-001", 24, 256);

echo $expiredFood->getSummary() . "\n";
echo $freshFood->getSummary() . "\n";
echo $electronic->getSummary() . "\n";
echo $phone->getSummary() . "\n";

$today = "2026-12-28";
echo "\nExpired food? " . ($expiredFood->isExpired($today) ? "Yes" : "No") . "\n";
echo "Fresh food expired? " . ($freshFood->isExpired($today) ? "Yes" : "No") . "\n";

echo "\nApplying a 10% discount to the smartphone:\n";
$phone->applyDiscount(10);
echo $phone->getSummary() . "\n";

echo "\nInheritance checks:\n";
echo "Is SmartPhone an instance of Product? " . ($phone instanceof Product ? "Yes" : "No") . "\n";
echo "SmartPhone parent class: " . get_parent_class($phone) . "\n";
