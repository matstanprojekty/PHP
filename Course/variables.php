<?php
    # dollar sign gives a sign to php that it will be a variable
    $name = "George"; 
    $age = 70;

    echo "There was a man named $name <br>";
    $name = "Mike"; # refreshing the value in a variable
    echo "$name had $age years <br>" ;

    var_dump($name); #checking the type of out variable
    echo "<br>";
    var_dump($age);
?>  