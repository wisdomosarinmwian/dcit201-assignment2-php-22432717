<?php
// Name: Wisdom Ewean Osarinmwian
// Student ID: 22432717
// Question 3: Polymorphism

declare(strict_types=1);

require_once 'PaymentMethod.php';
require_once 'Network.php';

class MobileMoney implements PaymentMethod {
    public function __construct(
        private Network $network,
        private string $phone
    ) {
        // Validate phone number: 10 digits starting with 0
        if (!preg_match('/^0\d{9}$/', $phone)) {
            throw new InvalidArgumentException("Phone number must be 10 digits starting with 0");
        }
    }
    
    public function getName(): string {
        return "Mobile Money ({$this->network->value} - {$this->phone})";
    }
    
    public function getFee(float $amount): float {
        return $amount * 0.01; // 1% fee
    }
}
