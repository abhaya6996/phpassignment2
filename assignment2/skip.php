<?php
// Program to print numbers from 1 to 20 but skip even numbers

for ($i = 1; $i <= 20; $i++) {
    if ($i % 2 == 0) {
        continue; // Skip even numbers
    }
    echo $i . "\n";
}
?>
