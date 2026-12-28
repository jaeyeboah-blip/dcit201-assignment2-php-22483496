<?php
declare(strict_types=1);

// Name: Jochobel Amma Essi Yeboah
// Student ID: 22483496
// Question 2: Inheritance

class Product
{
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku
    ) {
        if ($price < 0) {
            throw new InvalidArgumentException("Price cannot be negative.");
        }
    }

    final public function getSku(): string
    {
        return $this->sku;
    }

    final public function getPrice(): float
    {
        return $this->price;
    }

    public function applyDiscount(float $percent): void
    {
        if ($percent < 0 || $percent > 100) {
            throw new InvalidArgumentException("Discount must be between 0 and 100.");
        }

        $this->price -= ($this->price * $percent / 100);
    }

    public function getSummary(): string
    {
        return $this->name . " (" . $this->sku . ") - GHS " .
            number_format($this->price, 2);
    }
}

class FoodItem extends Product
{
    private string $expiryDate;

    public function __construct(
        string $name,
        float $price,
        string $sku,
        string $expiryDate
    ) {
        parent::__construct($name, $price, $sku);

        $date = DateTime::createFromFormat('!Y-m-d', $expiryDate);

        if (!$date || $date->format('Y-m-d') !== $expiryDate) {
            throw new InvalidArgumentException("Expiry date must use YYYY-MM-DD format.");
        }

        $this->expiryDate = $expiryDate;
    }

    public function isExpired(string $today): bool
    {
        return $this->expiryDate < $today;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " | Expiry Date: " . $this->expiryDate;
    }
}

class ElectronicItem extends Product
{
    protected int $warrantyMonths;

    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths
    ) {
        parent::__construct($name, $price, $sku);

        if ($warrantyMonths < 0) {
            throw new InvalidArgumentException("Warranty cannot be negative.");
        }

        $this->warrantyMonths = $warrantyMonths;
    }

    public function getSummary(): string
    {
        return parent::getSummary() .
            " | Warranty: " . $this->warrantyMonths . " months";
    }
}

class SmartPhone extends ElectronicItem
{
    private int $storageGB;

    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        int $storageGB
    ) {
        parent::__construct($name, $price, $sku, $warrantyMonths);

        if ($storageGB <= 0) {
            throw new InvalidArgumentException("Storage must be greater than zero.");
        }

        $this->storageGB = $storageGB;
    }

    public function getSummary(): string
    {
        return parent::getSummary() .
            " | Storage: " . $this->storageGB . "GB";
    }
}

// TESTING

echo "QUESTION 2: INHERITANCE\n";
echo "=======================\n\n";

$food1 = new FoodItem("Jasmine Rice 5kg", 120.00, "FD-001", "2025-10-10");
$food2 = new FoodItem("Milk Powder", 85.00, "FD-002", "2027-12-31");

$electronic = new ElectronicItem("Laptop", 4500.00, "EL-001", 24);

$phone = new SmartPhone("Samsung Galaxy", 3500.00, "SP-001", 12, 256);

echo "FOOD ITEMS\n";
echo $food1->getSummary() . "\n";
echo $food2->getSummary() . "\n";

$today = date("Y-m-d");

echo "Rice expired: ";
var_dump($food1->isExpired($today));

echo "Milk expired: ";
var_dump($food2->isExpired($today));

echo "\nELECTRONIC ITEMS\n";
echo $electronic->getSummary() . "\n";

echo "\nSMARTPHONE\n";
echo $phone->getSummary() . "\n";

echo "\nAPPLYING DISCOUNT\n";

$phone->applyDiscount(10);

echo "Phone after 10% discount:\n";
echo $phone->getSummary() . "\n";

echo "\nINHERITANCE CHECKS\n";

echo "Is smartphone a Product? ";
var_dump($phone instanceof Product);

echo "Is smartphone an ElectronicItem? ";
var_dump($phone instanceof ElectronicItem);

echo "SmartPhone parent class: " . get_parent_class($phone) . "\n";

echo "\nFINAL METHOD CHECK\n";
echo "getSku() is final and cannot be overridden by subclasses.\n";
echo "getPrice() is final and cannot be overridden by subclasses.\n";
echo "getSummary() is extendable by subclasses.\n";