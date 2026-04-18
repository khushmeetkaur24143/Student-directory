<?php include "db.php"; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Directory</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>🎓 Student Directory</h1>

    <!-- Search -->
    <input type="text" id="search" placeholder="Search student...">

    <br><br>
    <a href="add.php"><button>Add Student</button></a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Course</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody id="tableData">
            <?php
            $result = mysqli_query($conn, "SELECT * FROM students");

            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['name']}</td>
                    <td>{$row['course']}</td>
                    <td>
                        <a href='update.php?id={$row['id']}'>Edit</a> |
                        <a href='delete.php?id={$row['id']}'>Delete</a>
                    </td>
                </tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<script>
// Live Search (JS + PHP)
document.getElementById("search").addEventListener("keyup", function () {
    let value = this.value;

    let xhr = new XMLHttpRequest();
    xhr.open("GET", "search.php?query=" + value, true);

    xhr.onload = function () {
        document.getElementById("tableData").innerHTML = this.responseText;
    };

    xhr.send();
});
</script>

</body>
</html>