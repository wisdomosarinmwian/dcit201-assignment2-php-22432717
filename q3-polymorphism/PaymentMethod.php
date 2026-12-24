<?php
// Name: Wisdom Ewean Osarinmwian
// Student ID: 22432717
// Question 3: Polymorphism

declare(strict_types=1);

interface PaymentMethod {
    public function getName(): string;
    public function getFee(float $amount): float;
}
