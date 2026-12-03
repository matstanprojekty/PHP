<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Associative Arrays</title>
</head>
<body>
    <form action="associative_arrays.php" method="post">
        <input type="text" name="student">
        <input type="submit">
    </form>

    <?php
        $grades = array("Jim" => "A+", "Mat" => "B-", "John" => "C+"); # key and value --> values have to be unique
        $grades["Jim"] = "F";
        echo $grades["Jim"] . "<br>";
        echo count($grades) . "<br>";
        echo $grades[$_POST["student"]];

    ?>
</body>
</html>