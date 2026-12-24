<?php
// Name: Wisdom Ewean Osarinmwian
// Student ID: 22432717
// Question 3: Polymorphism

declare(strict_types=1);

require_once 'PaymentMethod.php';

class CashPayment implements PaymentMethod {
    public function getName(): string {
        return "Cash";
    }
    
    public function getFee(float $amount): float {
        return 0.0; // No fee for cash
    }
}
