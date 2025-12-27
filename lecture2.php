<?php
// Lecture 2: PHP repeat loops
    for($x=1;$x<=50;$x++) {
        echo "The number is: $x <br>";
    }

// Multiplication table using nested loops
    for($i=1;$i<=10;$i++) {
        echo "<h3>Multiplication Table of $i</h3>";
        for($j=1;$j<=10;$j++) {
            $product = $i * $j;
            echo "$i x $j = $product <br>";
        }
    }
    // Even numbers from 2 to 100
    echo "<h3>Even Numbers from 2 to 100</h3>";
    for($k=2;$k<=100;$k+=2) {
        echo "$k <br>";
    }
    // Odd numbers from 1 to 99
    echo "<h3>Odd Numbers from 1 to 99</h3>";
    for($m=1;$m<100;$m+=2) {
        echo "$m <br>";
    }
?>