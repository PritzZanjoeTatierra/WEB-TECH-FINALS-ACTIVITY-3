<!DOCTYPE html>
<html>
<body>

<form method="POST">

    Name:
    <input type="text" name="name">

    <br><br>

    Email:
    <input type="email" name="email">

    <br><br>

    <input type="submit" value="Submit">

    <input type="reset" value="Reset">

</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $email = $_POST['email'];

    echo "Name: " .$name. "<br>";
    echo "Email: " .$email;
}
?>

</body>
</html>