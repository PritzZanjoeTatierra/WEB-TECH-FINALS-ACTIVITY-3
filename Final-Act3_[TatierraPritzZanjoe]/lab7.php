<!DOCTYPE html>
<html>
<body>

<form method="post">
    Gender:

    <input type="radio" name="gender" value="Male"> Male

    <input type="radio" name="gender" value="Female"> Female

    <br><br>
    
    <input type="submit" value="Submit">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["gender"])) {
        echo "Selected Gender: " .htmlspecialchars($_POST["gender"]);
    } else {
        echo "Please select a gender.";
    }
}
?>

</body>
</html>