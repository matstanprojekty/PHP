<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculator</title>
</head>
<body>

    <form action="calculator.php" method="get">
        <input type="number" name="first_number">  <!--first input -->
        <br>
        <input type="number" name="second_number">  <!--second input -->
        <br>
        <input type="submit"> <!--submit needed to send these input to our server -->
    </form>
        First value is: <?php 
            $first = $_GET["first_number"]; # first input sended to the php script
            echo $first;
        ?>
        <br>

        Second value is: <?php 
            $second = $_GET["second_number"]; # second input sended to the php script
            echo $second;
        ?>
        <br>

        The sum of this two numbers is: <?php
            $summary = $first + $second; # first and second input sended to the php script and the sumary is given
            echo $summary;
        ?>
</body>
</html>