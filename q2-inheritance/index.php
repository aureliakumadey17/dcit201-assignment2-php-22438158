<?php
declare(strict_types=1);

// Name: Aurelia Kumadey
// Student ID: 22438158
// Question 2: Inheritance

require_once 'Product.php';

$food1 = new FoodItem("Rice", 120.00, "SC1", "2026-10-20");
$food2 = new FoodItem("Milo", 45.00, "SC2", "2027-06-15");

$electronic = new ElectronicItem("Laptop", 4500.00, "EI1", 24);
$phone = new SmartPhone("Samsung Galaxy", 3200.00, "SP1", 12, 256);

echo "PRODUCT SUMMARIES\n";
echo $food1->getSummary() . "\n";
echo $food2->getSummary() . "\n";
echo $electronic->getSummary() . "\n";
echo $phone->getSummary() . "\n\n";

echo "CHECKINNG EXPIRY\n";
echo "Rice expired: " . ($food1->isExpired("2026-12-29") ? "Yes" : "No") . "\n";
echo "Milo expired: " . ($food2->isExpired("2026-12-29") ? "Yes" : "No") . "\n\n";

echo "APPLYING DISCOUNT TO PHONE\n";
$phone->applyDiscount(10);
echo $phone->getSummary() . "\n\n";

echo "INHERITANCE CHECKS\n";
echo "Is SmartPhone an instance of Product?\n ";
echo ($phone instanceof Product) ? "Yes" : "No\n";

echo "SmartPhone parent class: " . get_parent_class($phone);
