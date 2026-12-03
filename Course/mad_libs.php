<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mad Libs</title>
</head>
<body>
    <form action="mad_libs.php" method="get">
        color: <input type="text" name="color"> <br>
        plural noun: <input type="text" name="noun"> <br>
        celebrity: <input type="text" name="celebrity"> <br>
        
        <input type="submit">
        <br><br>
    </form>

    <?php
        $color = $_GET["color"];
        $noun = $_GET["noun"];
        $celebrity = $_GET["celebrity"];

        echo "Roses are $color <br>";
        echo "$noun are blue <br>";
        echo "I love $celebrity <br>";
    ?>

</body>
</html>