<!DOCTYPE html>
<html>
<body>

<form method="POST">

    Age:
    <input type="number" name="age">

    <br><br>

    <input type="submit" value="Check">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $age = $_POST['age'];

    if (is_numeric($age) && $age >= 1 && $age <= 120) {
        echo "Valid age: " .$age;
    } else {
        echo "Invalid age entered.";
    }
}
?>

</body>
</html>