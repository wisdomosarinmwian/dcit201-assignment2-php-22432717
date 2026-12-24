<?php
// Name: Wisdom Ewean Osarinmwian
// Student ID: 22432717
// Question 3: Polymorphism

declare(strict_types=1);

require_once 'PaymentMethod.php';

class BankTransfer implements PaymentMethod {
    public function __construct(
        private string $bankName
    ) {}
    
    public function getName(): string {
        return "Bank Transfer ({$this->bankName})";
    }
    
    public function getFee(float $amount): float {
        return 3.50; // Flat fee of GHS 3.50
    }
}
