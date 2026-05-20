<!DOCTYPE html>
<html>
<body>

<form method="POST">

    Name:
    <input type="text" name="name" required>

    <br><br>

    Email:
    <input type="email" name="email" required>

    <br><br>

    Gender:
    <input type="radio" name="gender" value="Male" required> Male
    <input type="radio" name="gender" value="Female"> Female

    <br><br>

    Course:
    <select name="course" required>
        <option value="BSIT">BSIT</option>
        <option value="BSOA">BSOA</option>
        <option value="CCS">CCS</option>
        <option value="COA">COA</option>
    </select>

    <br><br>

    Hobbies:
    <input type="checkbox" name="hobbies[]" value="Reading"> Reading
    <input type="checkbox" name="hobbies[]" value="Gaming"> Gaming
    <input type="checkbox" name="hobbies[]" value="Sports"> Sports
    <input type="checkbox" name="hobbies[]" value="Cooking"> Cooking

    <br><br>

    Message:
    <br>
    <textarea name="message"></textarea>

    <br><br>

    <input type="submit" value="Register">

</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (empty($_POST['name'])) {
        echo "Name is required.<br>";
    }

    if (empty($_POST['email'])) {
        echo "Email is required.<br>";
    }

    if (empty($_POST['gender'])) {
        echo "Gender is required.<br>";
    }

    if (empty($_POST['course'])) {
        echo "Course is required.<br>";
    }

    if (
        !empty($_POST['name']) &&
        !empty($_POST['email']) &&
        !empty($_POST['gender']) &&
        !empty($_POST['course'])
    ) {

        $name = htmlspecialchars($_POST['name']);
        $email = htmlspecialchars($_POST['email']);
        $gender = htmlspecialchars($_POST['gender']);
        $course = htmlspecialchars($_POST['course']);
        $message = htmlspecialchars($_POST['message']);

        echo "<h3>Student Information</h3>";

        echo "Name: " .$name. "<br>";
        echo "Email: " .$email. "<br>";
        echo "Gender: " .$gender. "<br>";
        echo "Course: " .$course. "<br>";

        if (!empty($_POST['hobbies'])) {

        echo "Hobbies: ";

        echo implode(", ", array_map('htmlspecialchars', $_POST['hobbies']));

        echo "<br>";
    }

        echo "Message: " .$message. "<br>";
    }
}
?>

</body>
</html>