<?php
  $studentName = "Anika Tahasin Arshi";
  $studentId = "23-52890-2";
  $foodChoice = 3;
  $quantity = 3;

  switch($foodChoice){
    case 1:
      $foodItem = "Burger";
      $price = 5;
      break;
    case 2:
      $foodItem = "Pizza";
        $price = 8;
        break;
    case 3:
        $foodItem = "Sandwich";
        $price = 4;
        break;
    case 4:
        $foodItem = "Coffee";
        $price = 3;
        break;
    default:
        $foodItem = "Unknown";
        $price = 0;
}

$subtotal = $price * $quantity;

if ($subtotal >= 30) {
    $discountPercent = 20;
} elseif ($subtotal >= 20) {
    $discountPercent = 10;
} else {
    $discountPercent = 0;
}

$discountAmount = ($subtotal * $discountPercent) / 100;
$finalBill = $subtotal - $discountAmount;


echo "UNIVERSITY CAFETERIA\n";
echo "Student Name : $studentName\n";
echo "Student ID : $studentId\n";
echo "Food Item : $foodItem\n";
echo "Price : \$$price\n";
echo "Quantity : $quantity\n";
echo "\n";

echo "Ordered Items:\n";
for ($i = 1; $i <= $quantity; $i++) {
    echo "Item $i: $foodItem\n";
}

echo "\n";

echo "Subtotal : \$$subtotal\n";
echo "Discount : $discountPercent%\n";
echo "Discount Amount : \$$discountAmount\n";
echo "Final Bill : \$$finalBill\n";
echo "Thank you for visiting!\n";
?>
