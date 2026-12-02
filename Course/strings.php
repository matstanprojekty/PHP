<?php
    $phrase = "Giraffe Academy";
    echo $phrase;
    echo "<br>";
    echo strtolower($phrase); # change to all lower values

    echo "<br>";
    echo strtoupper($phrase); # change to all upper values

    echo "<br>";
    echo strlen($phrase); # length of the string

    echo "<br>";
    echo $phrase[0]; # indexing

    echo "<br>";
    $phrase[0] = "B"; # the assignment of the new value to the previous one
    echo $phrase;

    echo "<br>";
    echo str_replace("Biraffe", "Panda", $phrase); # replacement

    echo "<br>";
    echo substr($phrase, 8, 3); # cutting a value from a original string (in this case we are taking values from 8 to 11 of it)

    
?>