<?php
// Program to print prime numbers between 1 and 50

for ($num = 2; $num <= 50; $num++) {
    $isPrime = true;

    // Check divisibility from 2 to sqrt($num)
    for ($i = 2; $i <= sqrt($num); $i++) {
        if ($num % $i == 0) {
            $isPrime = false;
            break;
        }
    }

    if ($isPrime) {
        echo $num . "\n";
    }
}
?>
