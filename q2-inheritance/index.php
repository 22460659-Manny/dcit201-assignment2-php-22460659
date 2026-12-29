declare(strict_types=1);
<?php
// Emmanuel Kantanko | 22460659 | Question 2: Inheritance

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

echo "===== CAMPUS SHOP PRODUCTS =====\n\n";

// Create two food items
$food1 = new FoodItem(
    "Jasmine Rice 5kg",
    120.00,
    "FD-001",
    "2024-01-01"
);

$food2 = new FoodItem(
    "Milk Powder",
    85.00,
    "FD-002",
    "2027-12-31"
);

// Create an electronic item
$electronic = new ElectronicItem(
    "Laptop",
    4500.00,
    "EL-001",
    24
);

// Create a smartphone
$phone = new SmartPhone(
    "Samsung Galaxy",
    3500.00,
    "SP-001",
    12,
    256
);

// Display product summaries
echo "===== PRODUCT SUMMARIES =====\n";

echo $food1->getSummary() . "\n";
echo $food2->getSummary() . "\n";
echo $electronic->getSummary() . "\n";
echo $phone->getSummary() . "\n\n";

// Check food expiry dates
echo "===== FOOD EXPIRY CHECK =====\n";

$today = date('Y-m-d');

echo "Jasmine Rice expired: ";
echo $food1->isExpired($today) ? "Yes\n" : "No\n";

echo "Milk Powder expired: ";
echo $food2->isExpired($today) ? "Yes\n" : "No\n\n";

// Apply discount to smartphone
echo "===== SMARTPHONE DISCOUNT =====\n";

echo "Before discount:\n";
echo $phone->getSummary() . "\n";

$phone->applyDiscount(10);

echo "After 10% discount:\n";
echo $phone->getSummary() . "\n\n";

// Demonstrate inheritance
echo "===== INHERITANCE CHECK =====\n";

echo "Is SmartPhone a Product? ";
var_export($phone instanceof Product);
echo "\n";

echo "Direct parent class of SmartPhone: ";
echo get_parent_class($phone) . "\n";

echo "Is SmartPhone an ElectronicItem? ";
var_export($phone instanceof ElectronicItem);
echo "\n";

echo "\n===== END OF TESTING =====\n";
