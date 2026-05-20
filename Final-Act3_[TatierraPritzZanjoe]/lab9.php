<!DOCTYPE html>
<html>
<body>

<form method="post">
    Message:

    <br>

    <textarea name="message" rows="5" cols="40"></textarea>

    <br><br>
    
    <input type="submit" value="Send">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    echo "<h3>Your Message:</h3>";
    echo nl2br(htmlspecialchars($_POST["message"]));
}
?>

</body>
</html>