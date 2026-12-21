<?php
// Name: George Nuyekpe | Student ID: 22473231 | Question 2
declare(strict_types=1);

require_once __DIR__ . '/Product.php';
require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

$rice = new FoodItem('Jasmine Rice 5kg', 120, 'FD-001', '2027-06-30');
$milk = new FoodItem('Fresh Milk 1L', 25, 'FD-002', '2026-11-15');
$kettle = new ElectronicItem('Electric Kettle', 180, 'EL-001', 12);
$phone = new SmartPhone('Galaxy A15', 2200, 'PH-001', 24, 128);

foreach ([$rice, $milk, $kettle, $phone] as $product) {
    echo $product->getSummary() . PHP_EOL;
}

$today = '2026-12-21';
foreach ([$rice, $milk] as $food) {
    echo $food->getSku() . ' expired? ' . ($food->isExpired($today) ? 'Yes' : 'No') . PHP_EOL;
}

$phone->applyDiscount(10);
echo 'After 10% off: ' . $phone->getSummary() . PHP_EOL;

echo 'SmartPhone instanceof Product? ' . ($phone instanceof Product ? 'Yes' : 'No') . PHP_EOL;
$parent = get_parent_class($phone);
echo "Parent of SmartPhone: $parent" . PHP_EOL;
echo "Parent of $parent: " . get_parent_class($parent) . PHP_EOL;
