<?php
// Name: Wisdom Ewean Osarinmwian
// Student ID: 22432717
// Question 2: Inheritance

declare(strict_types=1);

require_once 'Product.php';

class FoodItem extends Product {
    public function __construct(
        string $name,
        float $price,
        string $sku,
        private string $expiryDate
    ) {
        parent::__construct($name, $price, $sku);
    }
    
    public function isExpired(string $today): bool {
        return strtotime($today) > strtotime($this->expiryDate);
    }
    
    public function getSummary(): string {
        return parent::getSummary() . " | Expires: {$this->expiryDate}";
    }
}
