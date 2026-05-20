<!DOCTYPE html>
<html>
<body>

<form method="post">

    Name:
    <input type="text" name="name"><br><br>

    Email:
    <input type="text" name="email"><br><br>

    Gender:
    <input type="radio" name="gender" value="Male"> Male
    <input type="radio" name="gender" value="Female"> Female
    <br><br>

    Course:
    <select name="course">
        <option value="">--Select--</option>
        <option value="BSIT">BSIT</option>
        <option value="BSOA">BSOA</option>
        <option value="CCS">CCS</option>
        <option value="COA">COA</option>
    </select>
    <br><br>

    Message:
    <br>
    <textarea name="message" rows="5" cols="40"></textarea>

    <br><br>
    <input type="submit" value="Submit">

</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = htmlspecialchars(trim($_POST["name"]));
    $email = htmlspecialchars(trim($_POST["email"]));
    $gender = isset($_POST["gender"]) ? htmlspecialchars($_POST["gender"]) : "";
    $course = htmlspecialchars($_POST["course"]);
    $message = htmlspecialchars($_POST["message"]);

    if (
        empty($name) ||
        empty($email) ||
        empty($gender) ||
        empty($course) ||
        empty($message)
    ) {
        echo "<p style='color:red;'>All fields are required.</p>";
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<p style='color:red;'>Invalid email format.</p>";
    }
    else {
        echo "<h3>Submitted Information</h3>";
        echo "Name: $name <br>";
        echo "Email: $email <br>";
        echo "Gender: $gender <br>";
        echo "Course: $course <br>";
        echo "Message: " . nl2br($message);
    }
}
?>

</body>
</html>