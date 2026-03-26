<?php
$conn = mysqli_connect("localhost", "root", "", "secure_login");

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}
?>