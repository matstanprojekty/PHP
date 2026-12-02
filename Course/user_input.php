<!DOCTYPE html>
<html lang="pl-PL">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Input</title>
</head>
<body>
    

    <form action="user_input.php" method="get">
        Name: <input type="text" name="name">
        <br>
        Age: <input type="number" name="age">
        <input type="submit">
    </form>
    <br>

    Your name is: <?php echo $_GET["name"]; ?>
    <br>
    Your age is: <?php echo $_GET["age"]; ?>


</body>
</html>