<?php
$conn = mysqli_connect("localhost", "root", "", "study_hub");

if (!$conn) {
    die("DB connection error: " . mysqli_connect_error());
}
?>
