<!DOCTYPE html>
<html>
<body>

<form method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">

    Name:
    <input type="text" name="name">

    <input type="submit" value="Submit">
</form>

<?php
if(isset($_POST['name'])) {

    $name = htmlspecialchars($_POST['name']);

    echo "Good Day, " .$name;
}
?>

</body>
</html>