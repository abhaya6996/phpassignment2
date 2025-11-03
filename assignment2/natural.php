<?php
$number = 1;   // Starting number
$sum = 0;      // Variable to store the sum

while ($number <= 10) {
    $sum = $sum + $number;  // Add current number to sum
    $number++;              // Increment number by 1
}

echo "The sum of the first 10 natural numbers is: $sum";
?>
