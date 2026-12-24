<?php
// Name: Wisdom Ewean Osarinmwian
// Student ID: 22432717
// Question 2: Inheritance

declare(strict_types=1);

require_once 'ElectronicItem.php';

class SmartPhone extends ElectronicItem {
    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        private int $storageGB
    ) {
        parent::__construct($name, $price, $sku, $warrantyMonths);
    }
    
    public function getSummary(): string {
        return parent::getSummary() . " | Storage: {$this->storageGB}GB";
    }
}
