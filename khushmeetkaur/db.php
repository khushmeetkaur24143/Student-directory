<?php
$conn = mysqli_connect("localhost", "root", "", "khushmeet");

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}
?>