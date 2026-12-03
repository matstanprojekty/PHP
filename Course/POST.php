<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password</title>
</head>
<body>
    <form action="POST.php" method="post">
        Password: <input type="password" name="password"> <br>
        <input type="submit">
</form>

<?php
if (isset($_POST["password"])) {
    echo htmlspecialchars($_POST["password"], ENT_QUOTES);
    }
?>

</body>
</html>