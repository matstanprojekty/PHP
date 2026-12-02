<?php

function printIn($text = "") {
    echo $text . "<br>";
} # extra function which is giving the possibility to avoid writing <br> all the time trying to create a new line

    printIn (40);

    echo -40;
    echo "<br>";

    echo -7.8;
    echo "<br>";

    echo 7+5;
    echo "<br>";

    echo 8 . 9;
    echo "<br>";

    echo 5.7 * 3;
    echo "<br>";

    echo 10 % 3;
    echo "<br>";

    $num = 10;
    $num ++;
    $num += 25;
    echo $num;
    echo "<br>";

    echo abs(-100); # absolute value
    echo "<br>";

    echo pow(2, 4); # 2 to the power of 4
    echo "<br>";

    echo max(2, 10);
    echo "<br>";

    echo min(2, 10);
    echo "<br>";

    echo round(2.5);
    echo "<br>";
    
    echo ceil(3.3); # to the highest, nearest value (in this case 4)
    echo "<br>"; 

    echo floor(3.3); # to the lowerst value, nearest value (in this case 3)
    echo "<br>";


?>