<?php
// Name: Wisdom Ewean Osarinmwian
// Student ID: 22432717
// Question 2: Inheritance

declare(strict_types=1);

class Product {
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku
    ) {}
    
    final public function getSku(): string {
        return $this->sku;
    }
    
    public function getPrice(): float {
        return $this->price;
    }
    
    public function getSummary(): string {
        return sprintf("%s (%s) - GHS %.2f", $this->name, $this->sku, $this->price);
    }
    
    public function applyDiscount(float $percent): void {
        $this->price -= ($this->price * $percent / 100);
    }
}
