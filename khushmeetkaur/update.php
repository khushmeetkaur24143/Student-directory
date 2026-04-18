<?php
include "db.php";

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM students WHERE id=$id"));

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $course = $_POST['course'];

    mysqli_query($conn, "UPDATE students SET name='$name', course='$course' WHERE id=$id");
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
<h2>Update Student</h2>

<form method="POST">
    <input type="text" name="name" value="<?php echo $data['name']; ?>"><br>
    
    <select name="course">
        <option <?php if($data['course']=="BCA") echo "selected"; ?>>BCA</option>
        <option <?php if($data['course']=="MCA") echo "selected"; ?>>MCA</option>
        <option <?php if($data['course']=="MBA") echo "selected"; ?>>MBA</option>
        <option <?php if($data['course']=="B.Tech") echo "selected"; ?>>B.Tech</option>
    </select><br>

    <button name="update">Update</button>
</form>

</div>

</body>
</html>