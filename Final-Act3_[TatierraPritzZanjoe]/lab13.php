<!DOCTYPE html>
<html>
<body>

<form method="POST">
    Username:
    <input type="text" name="username">

    <br><br>

    Password:
    <input type="password" name="password">

    <br><br>

    <input type="submit" value="Login">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    echo "Username: " .$_POST['username']. "<br>";
    echo "Password received securely.";
}
?>

</body>
</html>