<?php
// Name: Wisdom Ewean Osarinmwian
// Student ID: 22432717
// Question 2: Inheritance - Test Program

declare(strict_types=1);

require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

echo "=== CAMPUS SHOP PRODUCTS TEST ===\n\n";

// Create products
$food1 = new FoodItem("Jasmine Rice 5kg", 120.00, "FD-001", "2024-12-31");
$food2 = new FoodItem("Fresh Milk 1L", 15.50, "FD-002", "2023-11-20");
$electronic = new ElectronicItem("Bluetooth Speaker", 250.00, "EL-101", 12);
$phone = new SmartPhone("Samsung Galaxy A54", 2500.00, "PH-501", 24, 128);

echo "=== PRODUCT SUMMARIES ===\n";
echo "1. " . $food1->getSummary() . "\n";
echo "2. " . $food2->getSummary() . "\n";
echo "3. " . $electronic->getSummary() . "\n";
echo "4. " . $phone->getSummary() . "\n\n";

// Check expiry dates
$today = "2024-12-20";
echo "=== EXPIRY CHECK (Today: $today) ===\n";
echo "Jasmine Rice: " . ($food1->isExpired($today) ? "EXPIRED" : "FRESH") . "\n";
echo "Fresh Milk: " . ($food2->isExpired($today) ? "EXPIRED" : "FRESH") . "\n\n";

// Apply discount to phone
echo "=== DISCOUNT APPLICATION ===\n";
echo "Phone original price: GHS " . number_format($phone->getPrice(), 2) . "\n";
echo "Applying 10% discount...\n";
$phone->applyDiscount(10.0);
echo "Phone new price: GHS " . number_format($phone->getPrice(), 2) . "\n";
echo "Updated summary: " . $phone->getSummary() . "\n\n";

// instanceof and get_parent_class demonstration
echo "=== INHERITANCE VERIFICATION ===\n";
echo "SmartPhone instanceof Product: " . ($phone instanceof Product ? "TRUE" : "FALSE") . "\n";
echo "SmartPhone instanceof ElectronicItem: " . ($phone instanceof ElectronicItem ? "TRUE" : "FALSE") . "\n";
echo "SmartPhone instanceof SmartPhone: " . ($phone instanceof SmartPhone ? "TRUE" : "FALSE") . "\n";
echo "SmartPhone instanceof FoodItem: " . ($phone instanceof FoodItem ? "TRUE" : "FALSE") . "\n\n";

echo "Parent class of SmartPhone: " . get_parent_class($phone) . "\n";
echo "Parent class of ElectronicItem: " . get_parent_class($electronic) . "\n";
echo "Parent class of FoodItem: " . get_parent_class($food1) . "\n";
echo "Parent class of Product: " . (get_parent_class(new Product("Test", 1.0, "T-001")) ?: "None") . "\n\n";

// Demonstrate property access
echo "=== PROPERTY ACCESS TEST ===\n";
echo "SmartPhone can access \$name (protected): {$phone->getSummary()}\n";
echo "Attempting to access \$sku (private to Product):\n";
try {
    // This would fail: $phone->sku
    echo "Cannot directly access \$sku - it's private to Product class\n";
    echo "Must use getSku() method: {$phone->getSku()}\n";
} catch (Error $e) {
    echo "Error: {$e->getMessage()}\n";
}
