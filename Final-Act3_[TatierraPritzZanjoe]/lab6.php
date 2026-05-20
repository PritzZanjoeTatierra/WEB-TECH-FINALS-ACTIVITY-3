<!DOCTYPE html>
<html>
<body>

<form method="post">
    Email:

    <input type="text" name="email">

    <input type="submit" value="Validate">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];

    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Valid email: " .htmlspecialchars($email);
    } else {
        echo "Invalid email";
    }
}
?>

</body>
</html>