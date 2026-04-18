<?php include "db.php";

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $course = $_POST['course'];

    mysqli_query($conn, "INSERT INTO students (name, course) VALUES ('$name','$course')");
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<h2>Add Student</h2>

<form method="POST">
    <input type="text" name="name" placeholder="Enter Name" required><br>
    
    <select name="course">
        <option>BCA</option>
        <option>MCA</option>
        <option>MBA</option>
        <option>B.Tech</option>
    </select><br>

    <button name="submit">Add</button>
</form>

</div>

</body>
</html>