<!DOCTYPE html>
<html>
<body>

<form method="POST">

    Hobbies:

    <input type="checkbox" name="hobbies[]" value="Reading"> Reading
    <input type="checkbox" name="hobbies[]" value="Gaming"> Gaming
    <input type="checkbox" name="hobbies[]" value="Sports"> Sports
    <input type="checkbox" name="hobbies[]" value="Cooking"> Cooking

    <br><br>

    <input type="submit" value="Submit">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (!empty($_POST['hobbies'])) {

        echo "<h3>Selected Hobbies:</h3>";

        foreach ($_POST['hobbies'] as $hobby) {
            echo $hobby. "<br>";
        }

    } else {
        echo "No hobbies selected.";
    }
}
?>

</body>
</html>