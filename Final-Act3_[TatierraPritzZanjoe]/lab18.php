<!DOCTYPE html>
<html>
<body>

<form method="GET">

    Name:
    <input type="text" name="getname">

    <input type="submit" value="Send GET">
</form>

<?php
if (isset($_GET['getname'])) {
    echo "GET Value: " .$_GET['getname'];
}
?>

<hr>


<form method="POST">

    Name:
    <input type="text" name="postname">

    <input type="submit" value="Send POST">
</form>

<?php
if (isset($_POST['postname'])) {
    echo "POST Value: " .$_POST['postname'];
}
?>

</body>
</html>