<!DOCTYPE html>
<html>
<body>

<form method="post">
    Name:
    <input type="text" name="name"
        value="<?php echo isset($_POST['name']) ? $_POST['name'] : ''; ?>">

    <br><br>

    Email:
    <input type="email" name="email"
        value="<?php echo isset($_POST['email']) ? $_POST['email'] : ''; ?>">

    <br><br>

    <input type="submit" value="Submit">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    echo "Name: " .$_POST['name']. "<br>";
    echo "Email: " .$_POST['email'];
}
?>

</body>
</html>