<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>URL - parameters</title>
</head>
<body>
    <form action="url_parameters.php" method="get">
        Name: <input type="text" name="name"> <br>
        <input type="submit">
</form>

    <?php
    if (isset($_GET["name"])) {
        echo htmlspecialchars($_GET["name"], ENT_QUOTES, 'UTF-8');
    }
    ?>
</body>
</html>