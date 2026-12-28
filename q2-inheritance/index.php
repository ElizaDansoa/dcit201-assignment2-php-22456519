<?php
declare(strict_types=1);

// Name: Eliza Maame Yaa Dansoa Appiah
// Student ID: 22456519
// Question 2: Inheritance

require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

echo "===== CAMPUS SHOP PRODUCTS =====\n\n";

// Create two food items
$food1 = new FoodItem(
    "Jasmine Rice 5kg",
    120.00,
    "FD-001",
    "2025-10-15"
);

$food2 = new FoodItem(
    "Milk 1L",
    25.00,
    "FD-002",
    "2027-06-30"
);

// Create an electronic item
$electronic = new ElectronicItem(
    "Laptop",
    5500.00,
    "EL-001",
    24
);

// Create a smartphone
$phone = new SmartPhone(
    "Samsung Galaxy",
    4200.00,
    "SP-001",
    12,
    256
);

// Print product summaries
echo "Food Items:\n";
echo $food1->getSummary() . "\n";
echo $food2->getSummary() . "\n";

echo "\nExpiry Checks:\n";
echo "Jasmine Rice expired? ";
var_dump($food1->isExpired("2026-12-28"));

echo "Milk expired? ";
var_dump($food2->isExpired("2026-12-28"));

// Print electronic item and smartphone
echo "\nElectronic Item:\n";
echo $electronic->getSummary() . "\n";

echo "\nSmartphone:\n";
echo $phone->getSummary() . "\n";

// Apply a discount to the smartphone
echo "\nApplying 10% discount to smartphone...\n";
$phone->applyDiscount(10);

echo $phone->getSummary() . "\n";

// Demonstrate inheritance
echo "\nInheritance Checks:\n";

var_dump($phone instanceof Product);

echo "SmartPhone parent class: ";
echo get_parent_class($phone) . "\n";

echo "ElectronicItem parent class: ";
echo get_parent_class('ElectronicItem') . "\n";

echo "Is SmartPhone a Product? ";
var_dump(is_subclass_of($phone, Product::class));
