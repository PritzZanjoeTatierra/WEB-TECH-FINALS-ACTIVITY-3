<!DOCTYPE html>
<html>
<body>

<form method="post">
    Select Course:
    <select name="course">
        <option value="BSIT">BSIT</option>
        <option value="BSOA">BSOA</option>
        <option value="CCS">CCS</option>
        <option value="COA">COA</option>
    </select>

    <br><br>
    
    <input type="submit" value="Submit">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    echo "Selected Course: " .htmlspecialchars($_POST["course"]);
}
?>

</body>
</html>