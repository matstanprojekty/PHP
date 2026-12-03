<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Associative Arrays</title>
</head>
<body>
    <form action="associative_arrays_v2.php" method="post">
        Student: <input type="text" name="student">
        <input type="submit">
    </form>

    <?php
$grades = [
    "Jim" => "A+",
    "Pam" => "B-",
    "Oscar" => "C+"
];

if (isset($_POST["student"])) {
    $student = $_POST["student"];
    
    if (isset($grades[$student])) {
        echo htmlspecialchars($grades[$student], ENT_QUOTES, 'UTF-8');
    } else {
        echo "Student not found.";
    }
}
?>

</body>
</html>