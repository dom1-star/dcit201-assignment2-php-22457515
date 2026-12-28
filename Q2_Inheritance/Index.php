<?php

require_once "Product.php";

$food1 = new FoodItem(
    "Jasmine Rice 5kg",
    120.00,
    "FD-001",
    "2026-01-15"
);

$food2 = new FoodItem(
    "Milo 500g",
    65.00,
    "FD-002",
    "2027-12-30"
);

$electronic = new ElectronicItem(
    "HP Laptop",
    4500.00,
    "EL-001",
    12
);

$phone = new SmartPhone(
    "Samsung Galaxy",
    3500.00,
    "SP-001",
    24,
    256
);


echo "<h2>Campus Shop Products</h2>";

echo "<h3>Food Items</h3>";

echo $food1->getSummary() . "<br><br>";

echo $food2->getSummary() . "<br><br>";


echo "<h3>Food Expiry Check</h3>";

$today = "2026-12-28";

echo "Jasmine Rice expired: ";

echo $food1->isExpired($today) ? "Yes" : "No";

echo "<br>";

echo "Milo expired: ";

echo $food2->isExpired($today) ? "Yes" : "No";


echo "<h3>Electronic Item</h3>";

echo $electronic->getSummary() . "<br>";


echo "<h3>Smartphone</h3>";

echo $phone->getSummary() . "<br>";


echo "<h3>Smartphone After Discount</h3>";

$phone->applyDiscount(10);

echo $phone->getSummary() . "<br>";

echo "New Price: GHS "
    . number_format($phone->getPrice(), 2);


echo "<h3>Inheritance Test</h3>";

echo "<br>Is SmartPhone a Product? ";

var_dump($phone instanceof Product);

echo "<br>Is SmartPhone an ElectronicItem? ";

var_dump($phone instanceof ElectronicItem);

echo "<br>Is SmartPhone a SmartPhone? ";

var_dump($phone instanceof SmartPhone);

echo "<br><br>Direct Parent Class: ";

echo get_parent_class($phone);

?>
