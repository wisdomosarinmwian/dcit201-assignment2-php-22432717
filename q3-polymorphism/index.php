<?php
// Name: Wisdom Ewean Osarinmwian
// Student ID: 22432717
// Question 3: Polymorphism - Test Program

declare(strict_types=1);

require_once 'MobileMoney.php';
require_once 'CardPayment.php';
require_once 'CashPayment.php';
require_once 'BankTransfer.php';

function checkout(PaymentMethod $method, float $amount): string {
    $fee = $method->getFee($amount);
    $total = $amount + $fee;
    
    return sprintf(
        "Payment Method: %s\nAmount: GHS %.2f\nFee: GHS %.2f\nTotal: GHS %.2f",
        $method->getName(),
        $amount,
        $fee,
        $total
    );
}

echo "=== CHECKOUT PAYMENT METHODS TEST ===\n\n";

// Create array of payment methods
$paymentMethods = [
    new MobileMoney(Network::MTN, "0244567890"),
    new MobileMoney(Network::Telecel, "0201234567"),
    new CardPayment("4532123456789012"),
    new CashPayment(),
    new BankTransfer("GCB Bank")
];

$testAmount = 200.00;
$totalFees = 0.0;

echo "Processing payments for GHS $testAmount:\n";
echo "=" . str_repeat("=", 70) . "\n\n";

foreach ($paymentMethods as $index => $method) {
    echo "Payment " . ($index + 1) . ":\n";
    echo checkout($method, $testAmount) . "\n";
    $totalFees += $method->getFee($testAmount);
    echo "\n";
}

echo "=" . str_repeat("=", 70) . "\n";
echo sprintf("Total fees collected: GHS %.2f\n\n", $totalFees);

// Test invalid mobile money number
echo "=== VALIDATION TEST ===\n";
echo "Attempting to create Mobile Money with invalid phone number:\n";

try {
    $invalidMomo = new MobileMoney(Network::MTN, "123456");
    echo "ERROR: Invalid phone number was accepted!\n";
} catch (InvalidArgumentException $e) {
    echo "✓ Caught exception: {$e->getMessage()}\n";
}

try {
    $invalidMomo2 = new MobileMoney(Network::AirtelTigo, "1234567890");
    echo "ERROR: Phone not starting with 0 was accepted!\n";
} catch (InvalidArgumentException $e) {
    echo "✓ Caught exception: {$e->getMessage()}\n";
}

echo "\n=== POLYMORPHISM DEMONSTRATION ===\n";
echo "The checkout() function works with any PaymentMethod implementation\n";
echo "without knowing the specific type. Each object provides its own\n";
echo "getName() and getFee() behavior through polymorphism.\n";
