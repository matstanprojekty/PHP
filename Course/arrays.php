<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arrays</title>
</head>
<body>
    <?php
        $friends = array("Kevin", "Mat", "Oscar", 1, True);
        echo $friends . "<br>";
        echo $friends[1] . "<br>";
        $friends[2] = "Jake"; # update of an index's value
        echo $friends[2] . "<br>";
        echo count($friends) . "<br>";

    ?>
</body>
</html>